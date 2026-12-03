<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('roles') && ! Schema::hasTable('peran')) {
            Schema::rename('roles', 'peran');
        }

        if (Schema::hasTable('users') && ! Schema::hasTable('pengguna')) {
            Schema::rename('users', 'pengguna');
        }

        if (Schema::hasTable('customers') && ! Schema::hasTable('nasabah')) {
            Schema::rename('customers', 'nasabah');
        }

        foreach (['sessions', 'cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs'] as $table) {
            Schema::dropIfExists($table);
        }
    }

    public function down(): void
    {
        foreach (['failed_jobs', 'job_batches', 'jobs', 'cache_locks', 'cache', 'sessions'] as $table) {
            Schema::dropIfExists($table);
        }

        if (Schema::hasTable('nasabah') && ! Schema::hasTable('customers')) {
            Schema::rename('nasabah', 'customers');
        }

        if (Schema::hasTable('pengguna') && ! Schema::hasTable('users')) {
            Schema::rename('pengguna', 'users');
        }

        if (Schema::hasTable('peran') && ! Schema::hasTable('roles')) {
            Schema::rename('peran', 'roles');
        }
    }
};
