<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('storico_prezzi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_articolo')->constrained('articoli')->cascadeOnDelete();
            $table->foreignId('id_fornitore')->nullable()->constrained('fornitori')->nullOnDelete();
            $table->decimal('prezzo', 10, 4);
            $table->date('data');
            $table->string('fonte')->nullable(); // es. "offerta Promax 20/26", "listino Sacchi 2025"
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('storico_prezzi');
    }
};
