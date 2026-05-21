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
    Schema::create('payments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('bill_id')->constrained('bills')->onDelete('cascade');
        $table->decimal('amount_paid', 10, 2);
        $table->date('payment_date');
        $table->string('payment_method')->nullable();
        $table->string('reference_number')->nullable();
        $table->text('notes')->nullable();
        $table->foreignId('recorded_by')->nullable()->constrained('users')->onDelete('set null');
        $table->timestamps();
        
        $table->index('bill_id');
        $table->index('payment_date');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
