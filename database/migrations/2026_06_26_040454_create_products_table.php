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
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('product_code')->unique();      // ပစ္စည်းကုဒ် (ဥပမာ - PROD-001)
        $table->string('name');                        // ပစ္စည်းနာမည်
        $table->decimal('buying_price', 10, 2);        // ဝယ်ရင်းဈေး
        $table->decimal('selling_price', 10, 2);       // ရောင်းဈေး
        $table->integer('stock')->default(0);          // လက်ကျန်စတော့ အရေအတွက်
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
