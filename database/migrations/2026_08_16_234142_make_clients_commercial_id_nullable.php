<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Allow public/storefront clients without an assigned commercial.
     * Existing commercial clients keep their commercial_id.
     * Foreign key to users is preserved.
     */
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropForeign(['commercial_id']);
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->unsignedBigInteger('commercial_id')->nullable()->change();
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->foreign('commercial_id')
                ->references('id')
                ->on('users')
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Will fail if any client still has commercial_id = NULL.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropForeign(['commercial_id']);
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->unsignedBigInteger('commercial_id')->nullable(false)->change();
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->foreign('commercial_id')
                ->references('id')
                ->on('users')
                ->restrictOnDelete();
        });
    }
};
