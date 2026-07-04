<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('messages', function (Blueprint $table) {

    $table->id('message_id');

    $table->unsignedBigInteger('ticket_id');

    $table->enum('sender_type',['Parent','Staff']);

    $table->text('message_text');

    $table->timestamp('sent_time');

    $table->foreign('ticket_id')
          ->references('ticket_id')
          ->on('tickets')
          ->onDelete('cascade');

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
        Schema::dropIfExists('messages');
    }
};
