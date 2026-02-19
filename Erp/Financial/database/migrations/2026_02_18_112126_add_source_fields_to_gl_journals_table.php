<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {

        Schema::table('gl_journals', function (Blueprint $table) {

            $table->unsignedBigInteger('user_id')
                ->after('id');

            $table->string('source_module', 50)
                ->after('description');

            $table->string('source_type', 50)
                ->after('source_module');

            $table->unsignedBigInteger('source_id')
                ->after('source_type');

            $table->enum('status', [ 'draft', 'posted', 'reversed' ])
                ->default('posted')
                ->after('source_id');

            // Optional index for performance (recommended for ERP)
            $table->index(['user_id', 'source_module', 'source_type', 'source_id' ], 'gl_source_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropIndex('gl_source_index');

            $table->dropColumn([
               'source_module',
               'source_type',
               'source_id',
               'user_id',
               'status'
           ]);
        });
    }
};
