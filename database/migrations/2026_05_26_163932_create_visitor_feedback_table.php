<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVisitorFeedbackTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('visitor_feedback', function (Blueprint $table) {

        $table->id();

        $table->string('name')->nullable();

        $table->string('country')->nullable();

        $table->string('university')->nullable();

        $table->string('course')->nullable();

        $table->string('image')->nullable();

        $table->text('message')->nullable();

        $table->integer('rating')->default(5);

        $table->integer('status')->default(0);
        // 0 = pending
        // 1 = approved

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
        Schema::dropIfExists('visitor_feedback');
    }
}
