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
        Schema::create('items', function (Blueprint $table) {
            $table->id('item_id');
            $table->string('item_name');
            $table->string('image')->nullable();
            $table->double('rental_price'); 
            $table->integer('available_quantity')->length(11);
            $table->double('capital_price');
            $table->unsignedBigInteger('group_id');
            $table->foreign('group_id')->references('group_id')->on('item_groups');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};