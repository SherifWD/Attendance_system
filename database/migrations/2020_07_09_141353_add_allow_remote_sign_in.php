<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAllowRemoteSignIn extends Migration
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
            $table ->boolean ('remote_sign_in') ->default(1) ; 
            $table ->boolean ('sign_in_from_office_ips') ; 
            $table ->boolean ('sign_in_from_office_geolocation') ; 
            $table ->boolean ('allow_locations_custom_override') ;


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
            $table ->dropColumn('remote_sign_in') ; 
            $table ->dropColumn ('sign_in_from_office_ips') ; 
            $table ->dropColumn ('sign_in_from_office_geolocation') ; 
            $table ->dropColumn ('allow_locations_custom_override') ; 

        });
    }
}
