<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modifier_group_product', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('modifier_group_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(['product_id', 'modifier_group_id'], 'product_modifier_group_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modifier_group_product');
    }
};
