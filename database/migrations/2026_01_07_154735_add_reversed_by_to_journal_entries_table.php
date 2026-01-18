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
        Schema::table('accounting_journal_entries', function (Blueprint $table) {
            $table->uuid('reversed_by')->nullable()->after('created_by');
            $table->foreign('reversed_by')->references('id')->on('accounting_journal_entries')->onDelete('set null');
            $table->index('reversed_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounting_journal_entries', function (Blueprint $table) {
            $table->dropForeign(['reversed_by']);
            $table->dropIndex(['reversed_by']);
            $table->dropColumn('reversed_by');
        });
    }
};
