<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach ([
            'requested_osca_id' => fn (Blueprint $table) => $table->string('requested_osca_id')->nullable(),
            'requested_first_name' => fn (Blueprint $table) => $table->string('requested_first_name')->nullable(),
            'requested_last_name' => fn (Blueprint $table) => $table->string('requested_last_name')->nullable(),
            'requested_birthdate' => fn (Blueprint $table) => $table->date('requested_birthdate')->nullable(),
            'requested_contact_number' => fn (Blueprint $table) => $table->string('requested_contact_number')->nullable(),
            'requested_barangay' => fn (Blueprint $table) => $table->string('requested_barangay')->nullable()->default('Barangay Anomar'),
        ] as $column => $addColumn) {
            if (! Schema::hasColumn('users', $column)) {
                Schema::table('users', function (Blueprint $table) use ($addColumn) {
                    $addColumn($table);
                });
            }
        }
    }

    public function down(): void
    {
        $columns = array_values(array_filter([
            'requested_osca_id',
            'requested_first_name',
            'requested_last_name',
            'requested_birthdate',
            'requested_contact_number',
            'requested_barangay',
        ], fn (string $column) => Schema::hasColumn('users', $column)));

        if ($columns !== []) {
            Schema::table('users', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};
