<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration {
    public function up(): void {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // 🟢 Unique Product ID (10-digit combined: code + revision + manufacturing#)
            $table->string('product_id', 50)->unique();

            // 🟢 Individual components
            $table->string('product_code');
            $table->string('product_revision');
            $table->string('manufacturing_number');

            // 🟢 Module & Sub-Module Structure
            $table->string('product_type');      // e.g., Fuse, Capacitor
            $table->string('testing_type');      // e.g., Voltage Test, Thermal Test

            // 🟢 Optional detailed remarks
            $table->text('remarks')->nullable();

            // Laravel default timestamps
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('products');
    }
};
