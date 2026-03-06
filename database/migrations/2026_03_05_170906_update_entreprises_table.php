<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('entreprises', function (Blueprint $table) {
            // Champs manquants dans le modèle actuel
            if (!Schema::hasColumn('entreprises', 'logo')) {
                $table->string('logo')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('entreprises', 'nif_siret')) {
                $table->string('nif_siret')->nullable();
            }
            if (!Schema::hasColumn('entreprises', 'taille_entreprise')) {
                $table->string('taille_entreprise')->nullable();
            }
            if (!Schema::hasColumn('entreprises', 'email_contact')) {
                $table->string('email_contact')->nullable();
            }
            if (!Schema::hasColumn('entreprises', 'telephone')) {
                $table->string('telephone')->nullable();
            }
            if (!Schema::hasColumn('entreprises', 'pays')) {
                $table->string('pays')->nullable()->default('Cameroun');
            }
            if (!Schema::hasColumn('entreprises', 'avantages')) {
                $table->json('avantages')->nullable();
            }
            if (!Schema::hasColumn('entreprises', 'linkedin_url')) {
                $table->string('linkedin_url')->nullable();
            }
            if (!Schema::hasColumn('entreprises', 'facebook_url')) {
                $table->string('facebook_url')->nullable();
            }
            if (!Schema::hasColumn('entreprises', 'instagram_url')) {
                $table->string('instagram_url')->nullable();
            }
            if (!Schema::hasColumn('entreprises', 'twitter_url')) {
                $table->string('twitter_url')->nullable();
            }
            // Paramètres compte (settings)
            if (!Schema::hasColumn('entreprises', 'new_application_alert')) {
                $table->boolean('new_application_alert')->default(true);
            }
            if (!Schema::hasColumn('entreprises', 'weekly_report')) {
                $table->boolean('weekly_report')->default(true);
            }
            if (!Schema::hasColumn('entreprises', 'public_company_profile')) {
                $table->boolean('public_company_profile')->default(true);
            }
        });
    }

    public function down(): void
    {
        Schema::table('entreprises', function (Blueprint $table) {
            $table->dropColumn([
                'logo', 'nif_siret', 'taille_entreprise', 'email_contact',
                'telephone', 'pays', 'avantages', 'linkedin_url',
                'facebook_url', 'instagram_url', 'twitter_url',
                'new_application_alert', 'weekly_report', 'public_company_profile',
            ]);
        });
    }
};