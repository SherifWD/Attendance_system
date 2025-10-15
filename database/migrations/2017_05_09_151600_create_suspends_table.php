<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSuspendsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('suspension', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->timestamps();
        });
        Schema::table('users', function ($table) {
            $table->integer('active')->default(1);
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */

    
    public function down()
    {
        Schema::drop('suspends');
        Schema::table('users', function($table) {
            $table->dropColumn('active');
        });
    }
}
