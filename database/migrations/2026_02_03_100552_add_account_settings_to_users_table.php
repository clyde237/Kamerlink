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
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('email_notifications')->default(true)->after('remember_token');
            $table->boolean('push_notifications')->default(false);
            $table->boolean('newsletter')->default(true);
            $table->boolean('public_profile')->default(true);
            $table->boolean('email_search_allowed')->default(false);

            $table->string('preferred_language', 10)->default('fr');
            $table->string('preferred_timezone', 100)->default('Africa/Douala');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
