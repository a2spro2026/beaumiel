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
        Schema::create('product_formats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->string('label');
            $table->string('sku')->nullable()->unique();
            $table->decimal('price', 15, 2);
            $table->unsignedInteger('stock_quantity')->default(0);
            $table->unsignedInteger('stock_threshold')->default(0);
            $table->boolean('is_available')->default(true);
            $table->enum('status', ['actif', 'archive'])->default('actif');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['product_id', 'label']);
            $table->index(['product_id', 'status', 'is_available']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_formats');
    }
};
