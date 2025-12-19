<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_item_modifiers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_item_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('modifier_id')
                ->constrained()
                ->cascadeOnDelete();

            // copia del precio del modifier en el momento del pedido
            $table->integer('price')->default(0);

            $table->timestamps();

            $table->unique(['order_item_id', 'modifier_id'], 'order_item_modifier_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_item_modifiers');
    }
};
