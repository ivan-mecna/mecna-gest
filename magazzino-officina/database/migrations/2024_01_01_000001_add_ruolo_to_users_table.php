<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('ruolo', ['operatore', 'ufficio', 'admin'])->default('operatore')->after('email');
            $table->boolean('attivo')->default(true)->after('ruolo');
            $table->timestamp('ultimo_accesso')->nullable()->after('attivo');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['ruolo', 'attivo', 'ultimo_accesso']);
        });
    }
};
