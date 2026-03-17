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
            $table->string('codice', 50)->unique()->comment('Barcode / codice univoco');
            $table->string('descrizione', 255);
            $table->foreignId('id_categoria')->constrained('categorie')->cascadeOnDelete();
            $table->string('unita_misura', 20)->comment('pz, kg, mt, litri, ecc.');
            $table->decimal('giacenza_attuale', 10, 3)->default(0);
            $table->decimal('giacenza_minima', 10, 3)->default(0);
            $table->decimal('giacenza_ottimale', 10, 3)->default(0);
            $table->string('posizione', 100)->nullable()->comment('es. Scaffale A3');
            $table->string('fornitore', 150)->nullable();
            $table->string('codice_fornitore', 100)->nullable();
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
