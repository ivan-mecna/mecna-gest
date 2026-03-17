<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articoli', function (Blueprint $table) {
            $table->string('marca')->nullable()->after('descrizione');
            $table->decimal('prezzo_acquisto', 10, 4)->nullable()->after('prezzo_unitario');
            $table->date('data_aggiornamento_prezzo')->nullable()->after('prezzo_acquisto');
            $table->text('note_commerciali')->nullable()->after('note');
        });
    }

    public function down(): void
    {
        Schema::table('articoli', function (Blueprint $table) {
            $table->dropColumn(['marca', 'prezzo_acquisto', 'data_aggiornamento_prezzo', 'note_commerciali']);
        });
    }
};
