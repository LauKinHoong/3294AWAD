<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // To generate the table for items in database
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            //$table->string('category');
            $table->enum('category', ['keyboards-mice', 'storage-devices', 'audio-video-acc','cables','laptop-acc']);
            $table->text('description');
            $table->decimal('price', 10, 2);
            $table->string('image')->nullable();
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
        Schema::dropIfExists('items');
    }
}
