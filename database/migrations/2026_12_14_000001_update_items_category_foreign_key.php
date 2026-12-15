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
        if (! Schema::hasTable('items') || ! Schema::hasColumn('items', 'category_id')) {
            return;
        }

        Schema::table('items', function (Blueprint $table): void {
            $table->dropForeign(['category_id']);
        });

        Schema::table('items', function (Blueprint $table): void {
            $table->unsignedBigInteger('category_id')->nullable()->change();
            $table->foreign('category_id')
                ->references('id')
                ->on('categories')
                ->cascadeOnUpdate()
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('items') || ! Schema::hasColumn('items', 'category_id')) {
            return;
        }

        Schema::table('items', function (Blueprint $table): void {
            $table->dropForeign(['category_id']);
        });

        Schema::table('items', function (Blueprint $table): void {
            $table->foreign('category_id')
                ->references('id')
                ->on('categories')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }
};
