<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('femmes', function (Blueprint $table) {

            $table->id();

            // Informations personnelles
            $table->string('prenom');

            $table->string('nom');

            $table->date('date_naissance')->nullable();

            $table->string('profession')->nullable();

            // Localisation géographique
            $table->foreignId('quartier_id')
                ->constrained('quartiers')
                ->restrictOnDelete();

            // Agent ayant effectué le recensement
            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            // Statut de la fiche
            $table->enum('statut', [
                'en_attente',
                'validee',
                'a_verifier',
            ])->default('en_attente');

            // Informations de validation
            $table->foreignId('validated_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('validated_at')->nullable();

            $table->timestamps();

            $table->index('quartier_id');
            $table->index('created_by');
            $table->index('statut');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('femmes');
    }
};