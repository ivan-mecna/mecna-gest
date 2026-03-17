<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('utensili_prestiti', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_articolo')->constrained('articoli')->cascadeOnDelete();
            $table->foreignId('id_utente_prelievo')->constrained('users')->cascadeOnDelete();
            $table->dateTime('data_uscita');
            $table->date('data_rientro_prevista')->nullable();
            $table->dateTime('data_rientro')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('utensili_prestiti');
    }
};
