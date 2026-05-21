<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('daily_deliveries', function (Blueprint $table) {
        $table->id();
        $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
        $table->date('date');
        $table->foreignId('item_id')->constrained('bakery_items')->onDelete('cascade');
        $table->integer('quantity_delivered');
        $table->integer('quantity_returned')->default(0);
        $table->decimal('unit_price', 10, 2);
        $table->decimal('total_amount', 10, 2);
        $table->text('notes')->nullable();
        $table->timestamps();
        
        $table->index(['customer_id', 'date']);
        $table->index('date');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_deliveries');
    }
};
