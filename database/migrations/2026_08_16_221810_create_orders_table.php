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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('number')->unique();
            $table->foreignId('client_id')->constrained()->restrictOnDelete();
            $table->foreignId('commercial_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->enum('origin', ['public', 'commercial']);
            $table->enum('status', [
                'nouvelle',
                'confirmee',
                'en_preparation',
                'expediee',
                'livree',
                'annulee',
            ])->default('nouvelle');
            $table->dateTime('ordered_at');
            $table->string('delivery_name')->nullable();
            $table->string('delivery_phone', 30)->nullable();
            $table->string('delivery_city')->nullable();
            $table->string('delivery_address')->nullable();
            $table->text('delivery_notes')->nullable();
            $table->decimal('subtotal', 15, 2);
            $table->decimal('discount_total', 15, 2)->default(0);
            $table->decimal('total', 15, 2);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['commercial_id', 'status', 'ordered_at']);
            $table->index(['client_id', 'ordered_at']);
            $table->index(['origin', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
