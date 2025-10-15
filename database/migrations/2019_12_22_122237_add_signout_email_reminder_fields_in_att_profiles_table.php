<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddSignoutEmailReminderFieldsInAttProfilesTable extends Migration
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
            $table->integer('sign_out_reminder')->nullable();
            $table->time('sign_out_reminder_time')->nullable(); 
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
            $table->dropColumn('sign_out_reminder');
            $table->dropColumn('sign_out_reminder_time');
        });
    }
}

