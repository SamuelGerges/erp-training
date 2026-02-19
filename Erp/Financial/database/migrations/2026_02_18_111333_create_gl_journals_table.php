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
        Schema::create('gl_journals', function (Blueprint $table) {
            $table->id();

            $table->date('journal_date');

            $table->string('reference', 50)->unique();

            $table->text('description');

            $table->unsignedBigInteger('employee_id')->nullable();

            $table->timestamps();

            $table->index('journal_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gl_journals');
    }
};
