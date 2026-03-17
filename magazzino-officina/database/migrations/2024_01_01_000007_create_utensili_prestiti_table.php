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
            $table->foreignId('id_articolo')->constrained('articoli')->restrictOnDelete();
            $table->foreignId('id_utente')->constrained('users')->restrictOnDelete();
            $table->timestamp('data_uscita')->useCurrent();
            $table->date('data_rientro_prevista')->nullable();
            $table->timestamp('data_rientro')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('utensili_prestiti');
    }
};
