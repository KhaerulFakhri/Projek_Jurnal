<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('token_reset_kata_sandi');
        Schema::dropIfExists('password_reset_tokens');
    }

    public function down(): void
    {
        // Password reset storage is intentionally disabled for this application.
    }
};
