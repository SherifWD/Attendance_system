<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddAutoSignOutFieldsInAttProfilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        Schema::table('att_profiles', function (Blueprint $table) {
            $table->integer('auto_sign_out')->nullable();
            $table->time('auto_sign_out_time')->nullable(); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
        Schema::table('att_profiles', function (Blueprint $table) {
            $table->dropColumn('auto_sign_out');
            $table->dropColumn('auto_sign_out_time');
        });
    }
}
