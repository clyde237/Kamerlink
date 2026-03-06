<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('offres', function (Blueprint $table) {
            // Colonne ville (si absente)
            if (!Schema::hasColumn('offres', 'ville')) {
                $table->string('ville')->nullable()->after('departement');
            }
            // Colonne departement (si absente)
            if (!Schema::hasColumn('offres', 'departement')) {
                $table->string('departement')->nullable()->after('education_level');
            }
        });
    }

    public function down(): void
    {
        Schema::table('offres', function (Blueprint $table) {
            $table->dropColumn(['ville', 'departement']);
        });
    }
};
