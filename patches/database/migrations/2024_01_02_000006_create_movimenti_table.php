<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimenti', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_articolo')->constrained('articoli')->cascadeOnDelete();
            $table->foreignId('id_utente')->constrained('users')->cascadeOnDelete();
            $table->enum('tipo', ['carico', 'scarico']);
            $table->decimal('quantita', 10, 3);
            $table->decimal('giacenza_post', 10, 3)->comment('Giacenza calcolata automaticamente dopo il movimento');
            $table->string('causale', 150)->nullable();
            $table->foreignId('id_ordine')->nullable()->constrained('ordini')->nullOnDelete();
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimenti');
    }
};
