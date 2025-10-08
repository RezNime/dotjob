<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('profiles', function (Blueprint $table) {
        $table->id();
        // INI ADALAH KUNCI UNTUK MENGHUBUNGKAN PROFIL DENGAN PENGGUNA
        $table->foreignId('user_id')->constrained()->onDelete('cascade');

        // KOLOM-KOLOM UNTUK INFO PROFIL
        $table->string('headline')->nullable(); // Contoh: "Full Stack Developer at Dotjob"
        $table->text('bio')->nullable(); // Deskripsi singkat tentang diri
        $table->string('location')->nullable(); // Contoh: "Banda Aceh, Indonesia"
        $table->string('phone_number')->nullable();
        $table->string('website_url')->nullable(); // Link ke portofolio atau LinkedIn
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
