<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('order_number')->unique();
            $table->decimal('subtotal', 12, 2);
            $table->decimal('delivery_charge', 8, 2);
            $table->decimal('total', 12, 2);
            $table->string('delivery_area');
            $table->enum('status', ['pending', 'processing', 'on_delivery', 'completed', 'canceled'])->default('pending');
            $table->string('address')->nullable();
            $table->string('contact_phone')->nullable();
            $table->json('products');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('orders');
    }
};
