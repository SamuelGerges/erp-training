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
        Schema::create('vacation_requests', function (Blueprint $table) {
            $table->id();

            // No foreign keys (as requested)
            $table->unsignedBigInteger('employee_id'); // or user_id if you prefer

            $table->date('date_from');
            $table->date('date_to');

            // stored value (can be calculated in code before save)
            $table->unsignedSmallInteger('days_count');

            $table->string('leave_type', 30)->default('annual'); // annual | sick | unpaid ...


            $table->timestamps();

            $table->index('employee_id');
            $table->index(['date_from', 'date_to']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vacation_requests');
    }
};
