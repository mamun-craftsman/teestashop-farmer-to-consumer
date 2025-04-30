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
        Schema::create('farmers', function (Blueprint $table) {
            $table->id();
        
            $table->unsignedBigInteger('user_id')->index(); 
            $table->unsignedBigInteger('division_id');
            $table->unsignedBigInteger('district_id');
            $table->unsignedBigInteger('upazila_id');
            $table->unsignedBigInteger('union_id');
            $table->string('village')->nullable();
            $table->string('nid', 20)->nullable();
            $table->text('subcategories')->nullable(); 
            $table->timestamps();
            $table->index(['division_id', 'district_id', 'upazila_id', 'union_id']);
        });
        
        
    }

   
    public function down(): void
    {
        Schema::dropIfExists('farmers');
    }
};
