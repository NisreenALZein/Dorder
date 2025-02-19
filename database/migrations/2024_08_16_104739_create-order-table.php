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
            $table->string('uuid')->unique();
            $table->text('order');
            $table->enum('status',['completed','inProgress','waiting']) ;
            $table->foreignId('delivery_id')->references('id')->on('deliveries')->onDelete('cascade');
            $table->timestamp('scheduledTime') ;
            $table->string('estimatedTime');
            $table->unsignedBigInteger('address_id')->unique();
            $table->foreign('address_id')->on('address_books')->references('id')->onDelete('cascade');            $table->string('startDeliveryTime');
            $table->string('receivedTime');
            $table->boolean('Canceled');
            $table->boolean('IsVoice');
            $table->string('VoiceUrl');
            $table->text('images');
            $table->string('CancelNote');
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->integer('rate');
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
