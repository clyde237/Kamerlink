<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('candidats', function (Blueprint $table) {
            $table->date('date_naissance')->nullable();
            $table->string('adresse')->nullable();
            $table->string('linkedin')->nullable();
            $table->json('langues')->nullable(); // ex: {"Français": "Natif", "Anglais": "Courant"}
            $table->json('formations')->nullable(); // array d'objets
        });
    }

    public function down(): void
    {
        Schema::table('candidats', function (Blueprint $table) {
            $table->dropColumn(['date_naissance', 'adresse', 'linkedin', 'langues', 'formations']);
        });
    }
};
