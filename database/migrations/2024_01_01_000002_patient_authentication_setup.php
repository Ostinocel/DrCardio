<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Ajouter les nouvelles colonnes
            $table->string('telephone')->nullable()->after('email');
            $table->string('type_utilisateur')->default('patient')->after('telephone');
            $table->enum('type_identifiant', ['email', 'telephone'])->default('email')->after('type_utilisateur');
            $table->boolean('is_active')->default(false)->after('type_identifiant');
            $table->timestamp('activated_at')->nullable()->after('is_active');
            $table->timestamp('last_connexion_at')->nullable()->after('activated_at');
            $table->integer('tentatives_connexion')->default(0)->after('last_connexion_at');
            $table->timestamp('compte_bloque_jusquau')->nullable()->after('tentatives_connexion');
            $table->string('email')->nullable()->change();

        });

        Schema::create('otps', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('code');
            $table->enum('type', ['activation', 'reset_mot_de_passe', 'connexion', 'deux_facteurs'])
                ->default('activation');
            $table->enum('canal', ['email', 'telephone'])->default('email');
            $table->timestamp('expire_at');
            $table->boolean('used')->default(false);
            $table->timestamp('used_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('otps');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'telephone',
                'type_utilisateur',
                'type_identifiant',
                'is_active',
                'activated_at',
                'last_connexion_at',
                'tentatives_connexion',
                'compte_bloque_jusquau',
            ]);
           
        });
    }
};