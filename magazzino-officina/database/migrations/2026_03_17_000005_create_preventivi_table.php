<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('preventivi', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->unique(); // es. PREV-2026-001
            $table->foreignId('id_cliente')->constrained('clienti')->restrictOnDelete();
            $table->foreignId('id_utente')->constrained('users')->restrictOnDelete();
            $table->enum('stato', ['bozza', 'inviato', 'accettato', 'rifiutato', 'scaduto'])->default('bozza');
            $table->date('data_emissione');
            $table->date('data_validita')->nullable();
            $table->string('oggetto')->nullable();
            $table->text('note_interne')->nullable();
            $table->text('note_cliente')->nullable();
            $table->decimal('sconto_globale', 5, 2)->default(0);
            $table->decimal('totale_netto', 10, 2)->default(0);
            $table->decimal('totale_ivato', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('preventivi');
    }
};
