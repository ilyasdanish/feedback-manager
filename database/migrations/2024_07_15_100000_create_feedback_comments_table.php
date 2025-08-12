<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFeedbackCommentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('feedback_comments', function (Blueprint $table) {

            $table->id();
            $table->unsignedBigInteger('user_id'); // Commenter
            //$table->unsignedBigInteger('receiver_id'); // Receiver
            $table->unsignedBigInteger('feedback_id');
            $table->unsignedBigInteger('parent_id')->nullable(); // Parent comment ID (nullable for top-level comments)
            $table->text('body');
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('user_id')->references('id')->on('users');
            //$table->foreign('receiver_id')->references('id')->on('users');
            $table->foreign('feedback_id')->references('id')->on('feedback')->onDelete('cascade');
            $table->foreign('parent_id')->references('id')->on('feedback_comments')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('feedback_comments');
    }
}
