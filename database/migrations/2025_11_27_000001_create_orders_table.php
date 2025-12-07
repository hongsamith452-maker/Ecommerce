<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('Customer_name');
            $table->string('Customer_phone')->nullable();
            $table->string('Product_name');
            $table->unsignedInteger('Total_quantity');
            $table->decimal('Order_total', 10, 2);
            $table->date('Order_date');
            $table->unsignedBigInteger('User_id')->nullable();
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

