<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSignInIpAddressToSignInTable extends Migration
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

            $table ->string('sign_in_ip_address') ->nullable() ; 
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
            $table ->dropColumn('ip_address') ; 
        });
    }
}
