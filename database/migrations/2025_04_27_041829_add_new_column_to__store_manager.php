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
        Schema::table('store_managers', function (Blueprint $table) {
            //
            // create_store_managers_table.php
            $table->foreignId('store_id')->nullable()->constrained('stores')->nullOnDelete();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('_store_manager', function (Blueprint $table) {
            //
        });
    }
};
