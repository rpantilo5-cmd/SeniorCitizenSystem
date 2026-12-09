<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'senior_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->foreignId('senior_id')->nullable()->constrained('seniors')->nullOnDelete();
            });
        }

        if (! Schema::hasColumn('users', 'senior_link_status')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('senior_link_status')->default('pending');
            });
        }

        if (! Schema::hasColumn('users', 'senior_link_requested_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->timestamp('senior_link_requested_at')->nullable();
            });
        }

        if (! Schema::hasColumn('users', 'senior_linked_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->timestamp('senior_linked_at')->nullable();
            });
        }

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
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'senior_id')) {
                $table->dropConstrainedForeignId('senior_id');
            }

            $columns = array_values(array_filter([
                'senior_link_status',
                'senior_link_requested_at',
                'senior_linked_at',
            ], fn (string $column) => Schema::hasColumn('users', $column)));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
