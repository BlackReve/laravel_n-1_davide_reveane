<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Aggiunge la foreign key user_id: l'utente che ha inserito il libro (relazione One-to-Many).
     * Non va confuso con il campo "author", che è lo scrittore del libro.
     * La colonna è nullable così i libri già presenti nel database non bloccano la migrazione;
     * se l'utente viene eliminato, i libri che ha inserito restano ma senza utente collegato (SET NULL).
     */
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};
