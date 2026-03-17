<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articolo_fornitore', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_articolo')->constrained('articoli')->restrictOnDelete();
            $table->foreignId('id_fornitore')->constrained('fornitori')->restrictOnDelete();
            $table->string('codice_fornitore')->nullable();
            $table->decimal('prezzo', 10, 4);
            $table->date('data_offerta')->nullable();
            $table->boolean('principale')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();

            $table->unique(['id_articolo', 'id_fornitore']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articolo_fornitore');
    }
};
