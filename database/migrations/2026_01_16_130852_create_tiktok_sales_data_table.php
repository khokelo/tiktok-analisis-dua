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
        Schema::create('tiktok_sales_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('upload_id')->constrained()->onDelete('cascade');
            $table->dateTime('date_time');
            $table->string('campaign_name');
            $table->bigInteger('product_impressions');
            $table->bigInteger('product_clicks');
            $table->integer('items_sold');
            $table->integer('main_orders');
            $table->float('direct_gmv');
            $table->float('payment_rate');
            $table->integer('views');
            $table->float('follow_rate');
            $table->float('like_rate');
            $table->float('comment_rate');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tiktok_sales_data');
    }
};
