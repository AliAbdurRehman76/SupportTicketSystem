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
        Schema::create('students', function (Blueprint $table) {
    $table->id('student_id');
    $table->string('name');
    $table->string('class');
    $table->string('section');
    $table->string('roll_no');

    $table->unsignedBigInteger('parent_id');

    $table->foreign('parent_id')
          ->references('parent_id')
          ->on('parents')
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
        Schema::dropIfExists('students');
    }
};
