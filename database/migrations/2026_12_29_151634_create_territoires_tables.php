<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table des régions
        Schema::create('regions', function (Blueprint $table) {

            $table->id();
            $table->string('nom')->unique();
            $table->string('code')->nullable()->unique();
            $table->timestamps();

        });

        // Table des départements
        Schema::create('departements', function (Blueprint $table) {

            $table->id();

            $table->foreignId('region_id')
                ->constrained('regions')
                ->restrictOnDelete();

            $table->string('nom');
            $table->string('code')->nullable()->unique();
            $table->timestamps();

            $table->unique(['region_id', 'nom']);

        });

        // Table des arrondissements
        Schema::create('arrondissements', function (Blueprint $table) {

            $table->id();

            $table->foreignId('departement_id')
                ->constrained('departements')
                ->restrictOnDelete();

            $table->string('nom');
            $table->string('code')->nullable()->unique();
            $table->timestamps();

            $table->unique(['departement_id', 'nom']);
            $table->unique(['id', 'departement_id']);

        });

        // Table des communes
        Schema::create('communes', function (Blueprint $table) {

            $table->id();

            $table->foreignId('departement_id')
                ->constrained('departements')
                ->restrictOnDelete();

            $table->foreignId('arrondissement_id')->nullable();

            $table->foreign([
                'arrondissement_id',
                'departement_id'
            ])->references([
                'id',
                'departement_id'
            ])->on('arrondissements')
              ->restrictOnDelete();

            $table->string('nom');
            $table->string('code')->nullable()->unique();
            $table->timestamps();

            $table->unique(['departement_id', 'nom']);

        });

        // Table des quartiers et villages
        Schema::create('quartiers', function (Blueprint $table) {

            $table->id();

            $table->foreignId('commune_id')
                ->constrained('communes')
                ->restrictOnDelete();

            $table->string('nom');

            $table->enum('type', [
                'quartier',
                'village'
            ]);

            $table->string('code')->nullable()->unique();
            $table->timestamps();

            $table->unique(['commune_id', 'nom', 'type']);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quartiers');
        Schema::dropIfExists('communes');
        Schema::dropIfExists('arrondissements');
        Schema::dropIfExists('departements');
        Schema::dropIfExists('regions');
    }
};