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
    Schema::create('daily_assignments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('salesperson_id')->constrained('salespeople')->onDelete('cascade');
        $table->date('date');
        $table->foreignId('item_id')->constrained('bakery_items')->onDelete('cascade');
        $table->integer('quantity_assigned');
        $table->integer('quantity_returned')->default(0);
        $table->decimal('revenue', 10, 2)->default(0);
        $table->text('notes')->nullable();
        $table->timestamps();
        
        $table->unique(['salesperson_id', 'date', 'item_id']);
        $table->index(['salesperson_id', 'date']);
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_assignments');
    }
};
