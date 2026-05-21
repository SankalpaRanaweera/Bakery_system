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
    Schema::create('bills', function (Blueprint $table) {
        $table->id();
        $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
        $table->date('date');
        $table->decimal('total_amount', 10, 2);
        $table->enum('payment_status', ['OK', 'N/A', 'Partial'])->default('N/A');
        $table->decimal('paid_amount', 10, 2)->default(0);
        $table->decimal('outstanding_balance', 10, 2);
        $table->date('due_date')->nullable();
        $table->text('notes')->nullable();
        $table->timestamps();
        
        $table->index(['customer_id', 'date']);
        $table->index('payment_status');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};
