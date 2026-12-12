<?php

use App\Models\AssistanceRequest;
use App\Models\BenefitRelease;
use App\Models\Senior;
use App\Models\User;

test('admin dashboard shows senior, request, and benefit analytics', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $senior = null;

    foreach ([65, 75, 85, 95] as $index => $age) {
        $senior = Senior::create([
            'osca_id' => 'OSCA-ANALYTICS-'.($index + 1),
            'first_name' => 'Analytics',
            'last_name' => 'Senior '.$index,
            'birthdate' => now()->subYears($age)->toDateString(),
            'barangay' => 'Barangay Anomar',
        ]);
    }

    foreach (['Pending', 'Approved', 'Rejected'] as $status) {
        AssistanceRequest::create([
            'senior_id' => $senior->id,
            'request_type' => 'Medical Assistance',
            'status' => $status,
        ]);
    }

    foreach ([now()->toDateString(), now()->toDateString()] as $releaseDate) {
        BenefitRelease::create([
            'senior_id' => $senior->id,
            'benefit_type' => 'Senior benefit',
            'amount' => 1000,
            'release_date' => $releaseDate,
        ]);
    }

    BenefitRelease::create([
        'senior_id' => $senior->id,
        'benefit_type' => 'Older benefit',
        'amount' => 1000,
        'release_date' => now()->subMonths(7)->toDateString(),
    ]);

    $this->actingAs($admin)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Analytics')
        ->assertSee('Senior age groups')
        ->assertSee('Under 70')
        ->assertSee('70-79')
        ->assertSee('80-89')
        ->assertSee('90+')
        ->assertSee('Assistance requests')
        ->assertSee('Approved')
        ->assertSee('Rejected')
        ->assertSee('Benefit releases')
        ->assertSee('Monthly releases for the last six months')
        ->assertSee('aria-valuenow="2"', false);
});
