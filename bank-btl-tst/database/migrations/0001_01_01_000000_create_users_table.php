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
        // Table des utilisateurs
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique(); // Login par username
            $table->string('password');            // Mot de passe haché
            $table->rememberToken();               // Pour "se souvenir de moi"
            $table->timestamps();                  // created_at, updated_at
        });

        // Table de reset de mot de passe (par email)
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('username')->primary();  // modifié pour correspondre à `username` au lieu de `email`
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // Table des sessions utilisateur (si tu utilises le middleware 'web')
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
