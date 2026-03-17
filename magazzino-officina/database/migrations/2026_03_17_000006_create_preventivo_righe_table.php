<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('preventivo_righe', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_preventivo')->constrained('preventivi')->cascadeOnDelete();
            $table->foreignId('id_articolo')->constrained('articoli')->restrictOnDelete();
            $table->integer('posizione')->default(1);
            $table->string('descrizione_override')->nullable();
            $table->decimal('quantita', 10, 3);
            $table->decimal('prezzo_acquisto', 10, 4); // snapshot al momento del preventivo
            $table->decimal('ricarico', 5, 2)->default(0); // percentuale
            $table->decimal('prezzo_vendita', 10, 4); // prezzo_acquisto * (1 + ricarico/100)
            $table->decimal('sconto', 5, 2)->default(0);
            $table->decimal('prezzo_finale', 10, 4);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('preventivo_righe');
    }
};
