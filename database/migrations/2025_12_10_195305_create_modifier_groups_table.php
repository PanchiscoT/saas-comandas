<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modifier_groups', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tenant_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('name'); // Ej: "Salsas", "Extras", "Tamaño"

            // single = elegir 1, multiple = puede elegir varias opciones
            $table->enum('selection_type', ['single', 'multiple'])
                  ->default('single');

            $table->unsignedInteger('min_options')->default(0);
            $table->unsignedInteger('max_options')->nullable(); // null = sin límite

            $table->boolean('is_required')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modifier_groups');
    }
};
