<?php

namespace App\Http\Controllers\ApiControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\UserNotification ; 

class NotificationSettingsController extends Controller
{
    //

    public function store(Request $request)
    {
    	//store notifications settings



    	$user_notification = UserNotification::where('emp_id', auth() ->user() ->id) ->first() ;
    	$user_notification ->fill($request ->input()); 
    	$user_notification ->save() ; 


    	return response(['status' => 'success', 'msg' => 'Saved successfully']) ;
    	 


    }

    public function get(Request $request)
    {
    	$user_notification = UserNotification::where('emp_id', auth() ->user() ->id) ->first() ;

    	if(empty($user_notification)){
    		$user_notification = UserNotification::create([
    			'emp_id' => auth() ->user() ->id,
    			'notify_sign_in' => 0,
    			'notify_sign_out' => 0, 
    			'notify_new_request' => 1, 
    			'notify_request_action_taken' => 1, 
    			'notify_new_penality' => 1, 
    			'notify_no_sign_out' => 1, 
    			'notify_no_sign_out_reminder' => 1, 


    		]) ; 

    		

    	}

    	return response($user_notification); ;
    }
}
