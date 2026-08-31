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
        Schema::create('item_stock', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->string('qr_code')->unique();
            $table->decimal('unit_cost', 12, 2);
            $table->string('supplier')->nullable();
            $table->date('received_date')->nullable();
            $table->string('received_by')->nullable();
            $table->string('status')->default('in_stock'); // in_stock/sold_out/damaged
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_stock');
    }
};
