<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserNotificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_notifications', function (Blueprint $table) {
            
            $table->id();
            $table ->integer('notify_sign_in') ->nullable() ; 
            $table ->integer('notify_sign_out') ->nullable() ; 
            $table ->integer('notify_new_request') ->nullable() ; 
            $table ->integer('notify_new_penality') ->nullable() ; 
            $table ->integer('notify_no_sign_out') ->nullable() ; 
            $table ->integer('notify_no_sign_out_reminder') ->nullable() ; 
            $table ->string('emp_id') ; 
            $table ->integer('notify_request_action_taken') ->nullable() ; 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_notifications');
    }
}
