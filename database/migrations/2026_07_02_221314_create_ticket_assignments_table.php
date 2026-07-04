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
        Schema::create('ticket_assignments', function (Blueprint $table) {

    $table->id('assignment_id');

    $table->unsignedBigInteger('ticket_id');

    $table->unsignedBigInteger('staff_id');

    $table->date('assigned_date');

    $table->foreign('ticket_id')
          ->references('ticket_id')
          ->on('tickets')
          ->onDelete('cascade');

    $table->foreign('staff_id')
          ->references('staff_id')
          ->on('staff')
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
        Schema::dropIfExists('ticket_assignments');
    }
};
