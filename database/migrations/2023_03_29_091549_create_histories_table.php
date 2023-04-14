<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('histories', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('item_id');
            $table->string('item_name');
            $table->integer('quantity');
            //$table->date('date');
            $table->float('item_price');
            //$table->float('total');
            //$table->string('item_image');
            $table->bigInteger('user_id');
            //$table->date('date');
            //$table->string('phone');
            //$table->string('address');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('histories');
    }
};
