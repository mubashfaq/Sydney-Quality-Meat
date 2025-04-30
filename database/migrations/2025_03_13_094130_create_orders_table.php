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
            $table->id();
            $table->foreignId('user_id')->default(0)->constrained();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('phone');
            $table->string('address');
            $table->string('city');
            $table->string('state');
            $table->string('country')->nullable();
            $table->string('zip');
            $table->string('suburb')->nullable();
            $table->string('order_note')->nullable();
            $table->string('payment_status')->default('pending');
            $table->string('order_status')->default('pending');
            $table->string('subtotal');
            $table->string('total_GST')->nullable();
            $table->string('total');
            $table->string('stripe_payment_method_id')->nullable();
            $table->string('stripe_customer_id')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('delivery_charges');
            $table->string('deliverd_price')->nullable();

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
