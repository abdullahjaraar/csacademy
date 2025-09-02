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
        Schema::table('users', function (Blueprint $table) {
            //
            $table->string('degree')->after('password')->nullable();
            $table->text('bio')->after('password')->nullable();
            $table->string('country')->after('password')->nullable();
            $table->string('occupation')->after('password')->nullable();
            $table->string('gender')->after('password')->nullable();
            $table->string('contact')->after('password')->nullable()->unique();
            $table->date('dob')->after('country')->nullable();
            $table->json('midea_links')->after('password')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
