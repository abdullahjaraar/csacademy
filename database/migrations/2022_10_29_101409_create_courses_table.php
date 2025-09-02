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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->text('short_description');
            $table->text('long_description');
            $table->string('category');
            $table->string('level');
            $table->unsignedBigInteger('teacher_id')->after('level');
            $table->foreign('teacher_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('thumbnail')->nullable();
            $table->string('icon')->nullable();
            $table->boolean('isPashto')->default('0');
            $table->boolean('status')->default('0');
            $table->boolean('isContent')->default('0');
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
        Schema::dropIfExists('courses');
    }
};
