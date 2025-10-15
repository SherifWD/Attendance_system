<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Sign_in_out;
use App\Req;

class AddDaySubTypeFieldToSignInTable extends Migration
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
            $table->string('day_sub_type')->after('day_type')->nullable();
        });

        $half_days = Sign_in_out::where('day_type', '1st_half')->orWhere('day_type', '2nd_half')->get();
        foreach($half_days as $half_day)
        {
            $half_day->day_sub_type = 'Normal';
            $half_day->save();
        }

        //fix records in sign_in table edited from edit attendance with one of half day values
        $half_days = Req::where('type', 'Half Day')->whereNull('sub_type')->get();
        foreach($half_days as $half_day)
        {
            $half_day->sub_type = 'Normal';
            $half_day->save();
        }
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
            $table->dropColumn('day_sub_type');
        });
    }
}
