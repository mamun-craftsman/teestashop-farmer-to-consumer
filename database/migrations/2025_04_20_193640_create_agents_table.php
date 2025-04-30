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
    Schema::create('agents', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->unsignedBigInteger('division_id');
        $table->unsignedBigInteger('district_id');
        $table->unsignedBigInteger('upazila_id');
        $table->unsignedBigInteger('union_id');
        $table->string('village');
        $table->time('start_time');
        $table->time('end_time');
        $table->timestamps();
        $table->index(['division_id', 'district_id', 'upazila_id', 'union_id']);
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agents');
    }
};
