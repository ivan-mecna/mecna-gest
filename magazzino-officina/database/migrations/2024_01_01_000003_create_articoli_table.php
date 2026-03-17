<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articoli', function (Blueprint $table) {
            $table->id();
            $table->string('codice')->unique();
            $table->string('descrizione');
            $table->foreignId('id_categoria')->constrained('categorie')->restrictOnDelete();
            $table->string('posizione')->nullable();       // es. "A3-S2"
            $table->decimal('giacenza', 10, 3)->default(0);
            $table->decimal('scorta_minima', 10, 3)->default(0);
            $table->decimal('scorta_ottimale', 10, 3)->default(0);
            $table->string('unita_misura', 20)->default('pz');
            $table->string('fornitore')->nullable();
            $table->string('codice_fornitore')->nullable();
            $table->decimal('prezzo_unitario', 10, 4)->nullable();
            $table->text('note')->nullable();
            $table->boolean('attivo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articoli');
    }
};
