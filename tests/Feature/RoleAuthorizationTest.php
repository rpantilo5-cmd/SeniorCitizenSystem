<?php

use App\Models\User;

test('guests are redirected to login before role authorization', function () {
    foreach (['dashboard', 'seniors.index', 'assistance.index', 'benefits.index'] as $route) {
        $this->get(route($route))
            ->assertRedirect(route('login'));
    }
});

test('admin and super admin can access management pages', function (string $role) {
    $user = User::factory()->create(['role' => $role]);

    foreach (['dashboard', 'seniors.index', 'assistance.index', 'benefits.index'] as $route) {
        $this->actingAs($user)
            ->get(route($route))
            ->assertOk();
    }
})->with(['admin', 'super_admin']);

test('resident users cannot access management routes', function () {
    $user = User::factory()->create(['role' => 'resident']);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertRedirect(route('resident.dashboard'));

    foreach (['seniors.index', 'assistance.index', 'benefits.index'] as $route) {
        $this->actingAs($user)
            ->get(route($route))
            ->assertForbidden();
    }

    foreach (['assistance.store', 'benefits.store'] as $route) {
        $this->actingAs($user)
            ->post(route($route), [])
            ->assertForbidden();
    }
});

test('resident users can manage only their own account profile', function () {
    $user = User::factory()->create(['role' => 'resident']);

    $this->actingAs($user)
        ->get(route('resident.dashboard'))
        ->assertOk();

    $this->actingAs($user)
        ->get(route('resident.profile.edit'))
        ->assertOk();
});

test('admins are redirected from resident portal routes', function (string $role) {
    $user = User::factory()->create(['role' => $role]);

    $this->actingAs($user)
        ->get(route('resident.dashboard'))
        ->assertRedirect(route('dashboard'));
})->with(['admin', 'super_admin']);

test('resident users are redirected away from resident verification', function () {
    $resident = User::factory()->create(['role' => 'resident']);

    $this->actingAs($resident)
        ->get(route('resident.verification'))
        ->assertRedirect(route('resident.dashboard'));
});

test('rejected resident can resubmit corrected senior details', function () {
    $resident = User::factory()->create([
        'role' => 'resident',
        'senior_link_status' => 'rejected',
        'requested_osca_id' => 'OSCA-OLD-001',
        'requested_first_name' => 'Rovic',
        'requested_last_name' => 'Dean',
    ]);

    $this->actingAs($resident)
        ->post(route('resident.senior-link.request'), [
            'requested_osca_id' => 'OSCA-2026-001',
            'requested_first_name' => 'Rovic',
            'requested_last_name' => 'Dean',
            'requested_birthdate' => '1972-07-22',
            'requested_contact_number' => '09103863178',
            'requested_barangay' => 'Barangay Anomar',
        ])
        ->assertRedirect(route('resident.dashboard'))
        ->assertSessionHas('verification_sent');

    $this->assertDatabaseHas('users', [
        'id' => $resident->id,
        'requested_osca_id' => 'OSCA-2026-001',
        'senior_link_status' => 'pending',
    ]);
});

test('resident profile updates post to the resident-only route', function () {
    $user = User::factory()->create(['role' => 'resident']);

    $this->actingAs($user)
        ->get(route('resident.profile.edit'))
        ->assertOk()
        ->assertSee(route('resident.profile.update'), false);
});

test('verified resident can submit an assistance request for linked senior', function () {
    $senior = \App\Models\Senior::create([
        'osca_id' => 'OSCA-ASSIST-001',
        'first_name' => 'Assistance',
        'last_name' => 'Resident',
        'birthdate' => '1955-01-01',
        'barangay' => 'Barangay Anomar',
    ]);
    $resident = User::factory()->create([
        'role' => 'resident',
        'senior_id' => $senior->id,
        'senior_link_status' => 'verified',
    ]);

    $this->actingAs($resident)
        ->post(route('resident.assistance.store'), [
            'request_type' => 'Medical Financial Assistance',
            'details' => 'Laboratory assistance',
        ])
        ->assertRedirect(route('resident.dashboard'))
        ->assertSessionHas('assistance_sent');

    $this->assertDatabaseHas('assistance_requests', [
        'user_id' => $resident->id,
        'senior_id' => $senior->id,
        'request_type' => 'Medical Financial Assistance',
        'status' => 'Pending',
    ]);
});

test('unverified resident cannot submit assistance request', function () {
    $resident = User::factory()->create([
        'role' => 'resident',
        'senior_link_status' => 'pending',
    ]);

    $this->actingAs($resident)
        ->post(route('resident.assistance.store'), [
            'request_type' => 'Medical Financial Assistance',
            'details' => 'Test request',
        ])
        ->assertSessionHasErrors('request_type');
});

test('admin can verify and link a resident to a newly created senior', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $resident = User::factory()->create([
        'role' => 'resident',
        'senior_link_status' => 'pending',
        'requested_osca_id' => 'OSCA-VERIFY-001',
        'requested_first_name' => 'Verified',
        'requested_last_name' => 'Senior',
        'requested_birthdate' => '1955-01-01',
        'requested_contact_number' => '09123456789',
        'requested_barangay' => 'Barangay Anomar',
    ]);

    $this->actingAs($admin)
        ->post(route('resident.verification.verify', $resident))
        ->assertRedirect()
        ->assertSessionHas('success');

    $senior = \App\Models\Senior::where('osca_id', 'OSCA-VERIFY-001')->firstOrFail();

    $this->assertDatabaseHas('users', [
        'id' => $resident->id,
        'senior_id' => $senior->id,
        'senior_link_status' => 'verified',
    ]);

    $this->assertDatabaseHas('seniors', [
        'osca_id' => 'OSCA-VERIFY-001',
        'first_name' => 'Verified',
        'last_name' => 'Senior',
    ]);
});
