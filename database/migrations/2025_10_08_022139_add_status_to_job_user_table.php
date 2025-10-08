<?php

use Illuminate\Database\Migrations\Migration; // <-- Diperbaiki
use Illuminate\Database\Schema\Blueprint;    // <-- Diperbaiki
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('job_user', function (Blueprint $table) {
            $table->string('status')->default('pending')->after('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_user', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};