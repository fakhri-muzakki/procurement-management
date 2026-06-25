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
        Schema::create('purchase_request_items', function (Blueprint $table) {
            $table->ulid('id')->primary();

            $table->foreignUlid('purchase_request_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('item_name');

            $table->unsignedInteger('qty');

            $table->decimal('estimated_price', 15, 2)
                ->default(0);

            $table->text('specification')
                ->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_request_items');
    }
};
