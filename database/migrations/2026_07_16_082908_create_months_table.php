<?php

use App\Models\Month;
use App\Models\Year;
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
        Schema::create('months', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        // Création de la table pivot 'year_month'
        Schema::create('year_month', function (Blueprint $table) {
            $table->foreignIdFor(Year::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Month::class)->constrained()->cascadeOnDelete();
            $table->integer('month_hours'); // Renommé de monat_stunden
            $table->primary(['year_id', 'month_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('months');
        Schema::dropIfExists('year_month');
    }
};
