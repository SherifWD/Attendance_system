<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use Auth;
use App\User;
use App\Office;
use App\Suspend;
use Carbon\Carbon;

class userController extends Controller
{
    public function index(){
    	if(Auth::user()){
	    	if (Auth::user()->user_type == "Admin"){
	    		return redirect('/admin/companies');
	    	}elseif(Auth::user()->role_id == 1){
	    		return redirect('/admin/offices');
	    	}elseif(Auth::user()->role_id == 2){
	    		return redirect('/admin/att_profiles');
	    	}elseif(Auth::user()->role_id == 3){
	    		return redirect('/admin/reqs/Permissions');
	    	}elseif(Auth::user()->role_id == 4){
	    		return redirect('/admin/requests/Permissions');
	    	}
	    }else{
	    	return redirect('/login');
	    }
    }


    public function ifIsLoggedIn(){
    	if(Auth::user()){
    		return 1;
    	}else{
    		return 0;
    	}
    }


 //    public function test(){

	// // $mytime = Carbon::now()->format('Y-m-d');
	// // echo $mytime ;

 //    	$all_offices = Office::where('admin_show',1)->get();

	// 	foreach($all_offices as $office){
	// 		date_default_timezone_set($office->time_zone);
	// 		//Handling suspended employees
	// 		$office_employees = User::where('office_id',$office->id)->pluck('id');
	// 		$suspended_employees = Suspend::whereIn('user_id',$office_employees)->get();
	// 		foreach ($suspended_employees as $employee) {

	// 			//check if start date of suspension is equal today then make user suspend
	// 	        if(strtotime($employee->start_date) == strtotime(date("Y-m-d")) && $employee->end_date == Null) {
	// 	        	$current_employee = User::find($employee->user_id);
	// 	        	$current_employee->active = 0;
	// 	        	$current_employee->save();
	// 	        }
	// 	        ////check if start date of suspension is equal today then make user activate
	// 	        if(strtotime($employee->end_date) == strtotime(date("Y-m-d"))) {
	// 	        	$active_employee = User::find($employee->user_id);
	// 	            $active_employee->active = 1;
	// 	            $active_employee->save();
	// 	        }


	// 		}
	// 	}	

 //    }
 


}

