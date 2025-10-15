<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddAdminShowAndSetEndDateToNullNotNoneToSu extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('suspension', function (Blueprint $table) {
            $table->integer('admin_show')->default(0);
            $table->date('start_date')->nullable()->change();
        });

        $results = DB::table('suspension')->select('admin_show','end_date')->get();

        foreach ($results as $result){
            DB::table('suspension')
                ->update([
                    "admin_show" => "1",
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('suspension', function (Blueprint $table) {
            $table->dropColumn('admin_show');
            $table->date('start_date')->nullable(false)->change();
        });
    }
}
