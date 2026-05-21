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
    Schema::create('salespeople', function (Blueprint $table) {
        $table->id();
        $table->string('vehicle_number')->unique();
        $table->string('phone');
        $table->string('name');
        $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
        $table->boolean('is_active')->default(true);
        $table->timestamps();
        
        $table->index('vehicle_number');
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salespeople');
    }
};
