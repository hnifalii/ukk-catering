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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('order_number');
            $table->string('status');
            $table->time('done_time');
            $table->enum('delivery', ['direct', 'pickup', 'expedition'])->default('direct');
            $table->foreignId('address_id')->constrained('addresses');
            $table->enum('payment', ['cash', 'dana']);
            $table->string('notes')->nullable();
            $table->integer('total_price');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
