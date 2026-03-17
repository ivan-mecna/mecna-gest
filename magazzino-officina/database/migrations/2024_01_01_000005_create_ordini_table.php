<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ordini', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->unique(); // ORD-2026-001
            $table->string('fornitore');
            $table->enum('stato', ['bozza', 'inviato', 'ricevuto_parziale', 'ricevuto', 'annullato'])->default('bozza');
            $table->date('data_prevista')->nullable();
            $table->text('note')->nullable();
            $table->foreignId('id_utente')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ordini');
    }
};
