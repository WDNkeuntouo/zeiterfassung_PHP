<?php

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
        Schema::create('arbeitszeits', function (Blueprint $table) {
            $table->id();
            $table->date('datum')->unique();
            $table->string('ort');
            $table->string('beginn');
            $table->string('ende');
            $table->string('pause');
            $table->string('taetigkeit')->nullable();
            $table->string('notiz')->nullable();
            $table->string('arbeitStunden');
            $table->timestamps();
        });
        Schema::table('monats', function (Blueprint $table) {
            $table->foreignIdFor(Monat::class)->constrained()->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('arbeitszeits');
        Schema::table('monats', function (Blueprint $table) {
            $table->dropForeignIdFor(Monat::class);
        });
    }
};
