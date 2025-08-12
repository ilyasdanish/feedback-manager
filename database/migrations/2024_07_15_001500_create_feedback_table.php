<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFeedbackTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('feedback', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('location')->nullable();
            $table->json('images')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->foreign('category_id')->references('id')->on('categories')->nullOnDelete();  // Set to NULL on delete;;
            $table->unsignedBigInteger('template_id')->nullable();
            $table->foreign('template_id')->references('id')->on('templates')->nullOnDelete();  // Set to NULL on delete;;
            $table->unsignedBigInteger('status_id')->nullable();
            $table->foreign('status_id')->references('id')->on('statuses')->nullOnDelete();  // Set to NULL on delete;;
            $table->json('receiver_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();  // Set to NULL on delete;;
            $table->unsignedBigInteger('last_user_id')->nullable();
            $table->foreign('last_user_id')->references('id')->on('users')->nullOnDelete();  // Set to NULL on delete;;
            $table->json('form_data')->nullable();
            $table->integer('sort_order')->default(0);
            $table->integer('type')->default(1);
            $table->string('priority')->nullable();
            $table->dateTime('completed_date')->nullable();
            $table->dateTime('conducted_date')->nullable();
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
        Schema::dropIfExists('feedback');
    }
}
