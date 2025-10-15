<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Req;

class AddSubTypeFieldInRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        Schema::table('requests', function ($table) {
            $table->string('sub_type')->after('type')->nullable();
        });

        $half_days = Req::where('type', 'Half Day')->get();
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
        //
        Schema::table('requests', function($table) {
            $table->dropColumn('sub_type');
        });
    }
}
