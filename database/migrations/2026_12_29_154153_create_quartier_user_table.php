<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quartier_user', function (Blueprint $table) {

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('quartier_id')
                ->constrained('quartiers')
                ->restrictOnDelete();

            $table->timestamps();

            $table->primary(['user_id', 'quartier_id']);

            $table->index('quartier_id');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quartier_user');
    }
};