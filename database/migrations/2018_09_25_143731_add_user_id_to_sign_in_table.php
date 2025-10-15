<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddUserIdToSignInTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sign_in', function (Blueprint $table) {
             $table->integer('user_id')->nullable(); // who created this record, 0=>system
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sign_in', function (Blueprint $table) {
            $table->dropColumn('user_id');
        });
    }
}
