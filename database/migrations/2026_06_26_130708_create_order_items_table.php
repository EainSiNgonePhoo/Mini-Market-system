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
        Schema::create('order_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('order_id')->constrained()->onDelete('cascade'); // ဘယ်ဘောင်ချာလဲ
        $table->foreignId('product_id')->constrained()->onDelete('cascade'); // ဘယ်ပစ္စည်းလဲ
        $table->integer('quantity'); // အရေအတွက်
        $table->decimal('price', 10, 2); // ထိုအချိန်က ရောင်းဈေး
        $table->decimal('subtotal', 10, 2); // ပစ္စည်းတစ်ခုချင်းစီရဲ့ စုစုပေါင်း (ဈေးနှုန်း x အရေအတွက်)
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
