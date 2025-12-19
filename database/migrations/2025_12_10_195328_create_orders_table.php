<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('tenant_id')->index();
            $table->foreignId('created_by')->constrained('users');

            $table->string('customer_name')->nullable(); // opcional: nombre cliente
            $table->string('notes')->nullable();

            $table->enum('status', ['pending','preparing','ready','delivered','cancelled'])
                ->default('pending')->index();

            $table->unsignedInteger('items_count')->default(0);
            $table->unsignedBigInteger('subtotal')->default(0); // en CLP sin decimales
            $table->unsignedBigInteger('total')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
