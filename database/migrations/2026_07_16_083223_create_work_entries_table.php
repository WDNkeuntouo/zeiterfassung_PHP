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
        Schema::create('work_entries', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            $table->string('location');
            $table->string('start_time');
            $table->string('end_time');
            $table->integer('break_minutes');
            $table->string('activity');
            $table->string('note')->nullable();
            $table->integer('work_hours');
            $table->timestamps();

            // Ajout des clés étrangères directement ici pour plus de propreté
            $table->foreignIdFor(Month::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Year::class)->constrained()->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_entries');
    }
};
