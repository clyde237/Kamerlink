<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Colonne déjà présente dans create_conversations_table
        // Migration vide intentionnellement
    }

    public function down(): void
    {
        //
    }
};
