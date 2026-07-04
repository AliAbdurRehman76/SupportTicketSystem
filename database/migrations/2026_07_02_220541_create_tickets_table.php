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
       Schema::create('tickets', function (Blueprint $table) {

    $table->id('ticket_id');

    $table->string('title');

    $table->text('description');

    $table->string('issue_type');

    $table->enum('priority',['Low','Medium','High']);

    $table->enum('status',[
        'Open',
        'In Progress',
        'On Hold',
        'Resolved',
        'Closed'
    ]);

    $table->timestamp('created_date');

    $table->timestamp('closed_date')->nullable();

    $table->unsignedBigInteger('parent_id');

    $table->unsignedBigInteger('student_id');

    $table->unsignedBigInteger('department_id');

    $table->foreign('parent_id')
          ->references('parent_id')
          ->on('parents')
          ->onDelete('cascade');

    $table->foreign('student_id')
          ->references('student_id')
          ->on('students')
          ->onDelete('cascade');

    $table->foreign('department_id')
          ->references('department_id')
          ->on('departments')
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
        Schema::dropIfExists('tickets');
    }
};
