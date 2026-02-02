<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('accounting_journal_entries', function (Blueprint $table) {
            if (!Schema::hasColumn('accounting_journal_entries', 'source_type')) {
                $table->string('source_type', 100)->nullable()->after('description');
            }
            if (!Schema::hasColumn('accounting_journal_entries', 'source_id')) {
                $table->uuid('source_id')->nullable()->after('source_type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('accounting_journal_entries', function (Blueprint $table) {
            $table->dropColumn(['source_type', 'source_id']);
        });
    }
};
