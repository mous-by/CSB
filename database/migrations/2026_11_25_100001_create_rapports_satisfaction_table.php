<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Avis de satisfaction publiés par une application connectée (KalanNet) : témoignages reconnus par leur référence
 * dans l'application, et rapport chiffré (un par application, remplacé à chaque publication).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('temoignages', function (Blueprint $table) {
            $table->string('external_app', 60)->nullable()->after('source');
            $table->string('external_ref', 64)->nullable()->after('external_app');
            $table->unique(['external_app', 'external_ref']);
        });

        Schema::create('rapports_satisfaction', function (Blueprint $table) {
            $table->id();
            $table->string('application', 60)->unique();
            $table->unsignedInteger('total');
            $table->decimal('moyenne', 3, 1)->nullable();
            $table->unsignedTinyInteger('pct_satisfaits')->nullable();
            $table->unsignedInteger('nb_ecoles')->default(0);
            $table->json('repartition')->nullable();
            $table->json('points_forts')->nullable();
            $table->date('depuis')->nullable();
            $table->date('jusqua')->nullable();
            $table->timestamp('publie_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rapports_satisfaction');
        Schema::table('temoignages', function (Blueprint $table) {
            $table->dropUnique(['external_app', 'external_ref']);
            $table->dropColumn(['external_app', 'external_ref']);
        });
    }
};
