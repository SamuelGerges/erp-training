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
        Schema::create('gl_journal_lines', function (Blueprint $table) {
            $table->id();

            // Relation to gl_journal_lines (NO foreign key constraint)
            $table->unsignedBigInteger('journal_id');

            // Account reference (NO FK if you prefer)
            $table->unsignedBigInteger('account_id');


            $table->decimal('debit', 14, 2)->default(0);
            $table->decimal('credit', 14, 2)->default(0);

            $table->text('remark')->nullable();

            $table->timestamps();

            // Indexes
            $table->index('journal_id');
            $table->index('account_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gl_journal_lines');
    }
};
