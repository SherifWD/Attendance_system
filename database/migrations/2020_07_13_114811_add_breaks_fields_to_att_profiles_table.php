<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBreaksFieldsToAttProfilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('att_profiles', function (Blueprint $table) {
            //
            $table->integer('allow_break')->nullabe(); 
            $table->time('maximum_break_duration')->nullabe(); 
            $table->time('maximum_break_session_duration')->nullabe(); 
            $table->integer('number_of_allowed_break_sessions_per_day')->nullabe(); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('att_profiles', function (Blueprint $table) {
            //
            $table->dropColumn('allow_break');
            $table->dropColumn('maximum_break_duration');
            $table->dropColumn('maximum_break_session_duration');
            $table->dropColumn('number_of_allowed_break_sessions_per_day');
        });
    }
}
