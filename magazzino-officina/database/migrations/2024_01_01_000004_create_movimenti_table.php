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
            $table->foreignId('id_articolo')->constrained('articoli')->restrictOnDelete();
            $table->foreignId('id_utente')->constrained('users')->restrictOnDelete();
            $table->enum('tipo', ['carico', 'scarico']);
            $table->decimal('quantita', 10, 3);
            $table->decimal('giacenza_dopo', 10, 3);
            $table->string('causale')->nullable();
            $table->string('riferimento')->nullable(); // es. ordine, commessa
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimenti');
    }
};
