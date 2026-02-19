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
        Schema::create('chart_of_accounts', function (Blueprint $table) {
            $table->id();

            $table->string('name_ar', 150);
            $table->string('name_en', 150);

            $table->string('type', 20); // asset | liability | equity | revenue | expense

            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('chart_of_accounts')
                ->nullOnDelete(); // safer than cascade (don’t delete children by mistake)

            $table->unsignedTinyInteger('level')->default(1); // 1 Root, 2 Group, 3+ Sub

            $table->boolean('is_postable')->default(false);

            $table->timestamps();

            // Indexes (note: code already indexed via unique)
            $table->index('type');
            $table->index('parent_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chart_of_accounts');
    }
};
