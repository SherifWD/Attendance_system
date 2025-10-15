<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLngAndLatColsToSignInsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sign_in', function (Blueprint $table) {
            //

            $table ->string('sign_in_lng') ->nullable()  ;
            $table ->string('sign_in_lat') ->nullable() ; 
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
            //

            $table ->dropColumn('sign_in_lng') ; 
            $table ->dropColumn('sign_in_lat') ; 
        });
    }
}
