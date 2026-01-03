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
        Schema::create('accounting_journal_entry_lines', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('journal_entry_id');
            $table->uuid('account_id');
            $table->decimal('debit', 15, 2)->default(0);
            $table->decimal('credit', 15, 2)->default(0);
            $table->text('description')->nullable();
            $table->string('reference')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['journal_entry_id', 'account_id']);
        });
        
        // Add foreign keys after table creation
        Schema::table('accounting_journal_entry_lines', function (Blueprint $table) {
            $table->foreign('journal_entry_id', 'journal_entry_lines_journal_entry_fk')
                ->references('id')
                ->on('accounting_journal_entries')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            
            $table->foreign('account_id', 'journal_entry_lines_account_fk')
                ->references('id')
                ->on('accounting_accounts')
                ->onDelete('restrict')
                ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounting_journal_entry_lines');
    }
};
