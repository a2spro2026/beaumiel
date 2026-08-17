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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->restrictOnDelete();
            $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
            $table->decimal('amount', 15, 2);
            $table->dateTime('paid_at');
            $table->enum('method', ['especes', 'virement', 'cheque', 'carte', 'autre']);
            $table->string('reference')->nullable();
            $table->enum('status', ['valide', 'annule'])->default('valide');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['order_id', 'status', 'paid_at']);
            $table->index(['recorded_by', 'paid_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
