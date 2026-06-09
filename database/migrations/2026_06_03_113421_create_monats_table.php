<?php

use App\Models\Jahr;
use App\Models\Monat;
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
        Schema::create('monats', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });
        Schema::create('jahr_monat', function (Blueprint $table) {
            $table->foreignIdFor(Jahr::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Monat::class)->constrained()->cascadeOnDelete();
            $table->string('monat_stunden');
            $table->primary(['jahr_id', 'monat_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monats');
        Schema::dropIfExists('jahr_monat');
    }
};
