<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payment_attempts', function (Blueprint $table) {
            $table->id();

            /**
             * NOTE: Added a foreign key constraint on 'order_id' with cascade delete.
             * This ensures related records are automatically removed when an order is deleted.
             */
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('provider');
            $table->string('reference')->nullable();
            $table->string('status');

            $table->longText('request_payload')->nullable();
            $table->longText('response_payload')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_attempts');
    }
};
