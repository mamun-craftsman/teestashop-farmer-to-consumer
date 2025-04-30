<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();

            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subcategory_id')->constrained()->cascadeOnDelete();

            $table->text('description')->nullable();
            $table->text('tags')->nullable();
            $table->string('origin');

            $table->enum('special_badge', ['New', 'Sale', 'Pre-Order'])->nullable();

            $table->boolean('returnable')->default(false);
            $table->text('return_cause')->nullable();

            $table->enum('status', ['publish', 'suspended', 'pending'])->default('pending');
            $table->enum('stage', [
                'waiting_for_collection',
                'no_demand',
                'collected_by_agent',
                'shipped_to_store',
                'collected_by_store_manager',
                'ready_to_sell'
            ])->default('waiting_for_collection');

            $table->boolean('featured')->default(false);

            $table->decimal('farmer_price', 10, 2);
            $table->string('farmer_unit');
            $table->unsignedInteger('stock')->default(0);

            $table->decimal('sbusiness_price', 10, 2);
            $table->string('sbusiness_unit');

            $table->decimal('mbusiness_price', 10, 2);
            $table->string('mbusiness_unit');

            $table->decimal('mrp_price', 10, 2);
            $table->string('mrp_unit');

            $table->foreignId('farmer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('agent_id')->constrained()->cascadeOnDelete();
            $table->foreignId('store_manager_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();

            $table->timestamps();

            $table->index(['status', 'stage', 'store_id']);
        });

        Schema::create('product_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('file_path');
            $table->enum('type', ['image', 'video']);
            $table->boolean('is_thumbnail')->default(false);
            $table->boolean('public')->default(true);
            $table->string('caption')->nullable();
            $table->timestamps();

            $table->index(['product_id', 'is_thumbnail']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_files');
        Schema::dropIfExists('products');
    }
};
