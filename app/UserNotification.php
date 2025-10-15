<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserNotification extends Model
{
    //

    protected $table  = 'user_notifications' ; 
    // protected $guarded = [] ; 
    public $timestamps = false ; 

    protected $fillable = [
    	'emp_id',
    	'notify_sign_in',
    	'notify_sign_out',
    	'notify_new_request',
    	'notify_request_action_taken',
    	'notify_new_penality',
    	'notify_no_sign_out',
    	'notify_no_sign_out_reminder',
    ] ;


}
