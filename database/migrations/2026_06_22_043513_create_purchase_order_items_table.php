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
        Schema::create('purchase_order_items', function (Blueprint $table) {
            $table->ulid('id')->primary();

            $table->string('receipt_no')->unique();

            $table->foreignUlid('purchase_order_id')
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignUlid('received_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('received_at');
            $table->string('delivery_note')->nullable();
            $table->string('invoice_number')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_order_items');
    }
};
