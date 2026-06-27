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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            // ဘယ်ပစ္စည်းကို ရောင်းလဲသိအောင် products table နဲ့ ချိတ်ဆက်တာ
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->integer('quantity');  // ရောင်းရသည့် အရေအတွက်
            $table->decimal('total_price', 10, 2);   // စုစုပေါင်း ကျသင့်ငွေ
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
