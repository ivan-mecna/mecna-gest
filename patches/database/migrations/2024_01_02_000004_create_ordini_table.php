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
            $table->string('numero', 50)->nullable();
            $table->string('fornitore', 150);
            $table->enum('stato', ['bozza', 'inviato', 'ricevuto_parziale', 'ricevuto', 'annullato'])
                ->default('bozza');
            $table->date('data_prevista')->nullable();
            $table->foreignId('id_utente_creazione')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ordini');
    }
};
