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
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->ulid('id')->primary();

            $table->string('po_number')->unique();

            $table->foreignUlid('purchase_request_id')
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignUlid('vendor_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('status');

            $table->timestamp('sent_at')
                ->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};
