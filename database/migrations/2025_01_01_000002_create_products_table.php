<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            /**
             * NOTE: Added a foreign key constraint on 'vendor_id' with cascade delete.
             * This ensures related records are automatically removed when an vendor is deleted.
             */
            $table->foreignId('vendor_id')->constrained()->cascadeOnDelete();
            $table->string('name');

            /**
             * NOTE: Added a unique constraint on 'sku'.
             */
            $table->string('sku')->unique();

            $table->string('price');
            $table->longText('metadata')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
