<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ordine_righe', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_ordine')->constrained('ordini')->cascadeOnDelete();
            $table->foreignId('id_articolo')->constrained('articoli')->restrictOnDelete();
            $table->decimal('quantita_ordinata', 10, 3);
            $table->decimal('quantita_ricevuta', 10, 3)->default(0);
            $table->decimal('prezzo_unitario', 10, 4)->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ordine_righe');
    }
};
