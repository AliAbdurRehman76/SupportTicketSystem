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
       Schema::create('status_histories', function (Blueprint $table) {

    $table->id('history_id');

    $table->unsignedBigInteger('ticket_id');

    $table->string('old_status');

    $table->string('new_status');

    $table->timestamp('changed_date');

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
        Schema::dropIfExists('status_histories');
    }
};
