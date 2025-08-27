<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('borrows', function (Blueprint $table) {
            $table->foreign(['book_id'], 'fk_borrows_book')->references(['id'])->on('books')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['user_id'], 'fk_borrows_user')->references(['id'])->on('users')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('borrows', function (Blueprint $table) {
            $table->dropForeign('fk_borrows_book');
            $table->dropForeign('fk_borrows_user');
        });
    }
};
