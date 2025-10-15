<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;

use App\Http\Helpers\Helpers;
use App\Http\Helpers\SignInOut;
use App\Sign_in_out;
use App\User;
use Auth;
use DateTime;
use App\Req;
use App\Penalty;
use DB;
use App\Office;
use App\Suspend;

class cronjobController extends Controller
{

	public function run()
	{
    	$all_offices = Office::where('admin_show',1)->get();
		// ini_set('max_execution_time', '2000');

		foreach($all_offices as $office){
			date_default_timezone_set($office->time_zone);
			$office_employees = User::where('office_id',$office->id)->pluck('id');
			//Handling suspended employees
			$suspended_employees = Suspend::whereIn('user_id', $office_employees)->where('admin_show', 1)->get();
			foreach ($suspended_employees as $employee) {
				//check if start date of suspension is equal today then make user suspend
		        if(strtotime($employee->start_date) == strtotime(date("Y-m-d"))) {
		        	$current_employee = User::find($employee->user_id);
		        	$current_employee->active = 0;
		        	$current_employee->save();
		        }
		        ////check if start date of suspension is equal today then make user activate
		        if(strtotime($employee->end_date) == strtotime(date("Y-m-d"))) {
		        	$active_employee = User::find($employee->user_id);
		            $active_employee->active = 1;
		            $active_employee->save();
		        }
			}
			//End handling suspended employees
			
			// Handling past days
			$employees = User::join('att_profiles', 'users.att_profile_id', '=', 'att_profiles.id')
				        ->where('users.office_id',$office->id)
				        // ->where('att_profiles.sign_in_req',1)
				        ->where('users.admin_show',1)
				        ->where('users.active',1)//updating
				        ->select('users.*')
				        ->get();
	        $arr=array(); 

			foreach($employees as $employee){
				$now = date("Y-m-d H:i:s");
				$profile = Helpers::getProfile($employee->id,"normal");
				// get the last ended date
				$last_ended_datetime = Helpers::moveUntill($now,"24:00:00",$profile->end_of_day,"Backward");
				$last_ended_datetime = date("Y-m-d H:i:s",strtotime($last_ended_datetime." -2 seconds"));
				$dayLimits = Helpers::getDayLimits($last_ended_datetime,$employee->id,"normal");
				$last_ended_day = date("Y-m-d",strtotime($dayLimits['start_of_day']));

				// get the last started date
				$last_started_day = Helpers::moveUntill($now,"24:00:00",$profile->sign_in_start_time,"Backward");
				$dayLimits = Helpers::getDayLimits($last_started_day,$employee->id,"normal");
				$last_started_day = date("Y-m-d",strtotime($dayLimits['start_of_day']));
				
				//set reminder signout datetime 
				$sign_out_reminder=0;
				if($profile->sign_out_reminder==1)
				{
					$sign_out_reminder=1;
					$reminder_time=Helpers::timeToDateTimeWithDate($last_started_day,$profile->sign_out_reminder_time);
				}

				//set auto signout datetime
				$auto_sign_out=0;
				if($profile->auto_sign_out==1)
				{
					$auto_sign_out=1;
					$auto_sign_out_time=Helpers::timeToDateTimeWithDate($last_started_day,$profile->auto_sign_out_time);
				}

				// The suggested dates that shoud have been filled for this user
				if($employee->getProfile->sign_in_req)
					$get_suggested_days_for_this_employees = Helpers::getDatesBetweenDateTimes($employee->starts_at,$last_ended_day);
				else
					$get_suggested_days_for_this_employees = Helpers::getDatesBetweenDateTimes($employee->starts_at,$last_started_day);
				

				$suggested_day_to_array  = array();
				foreach($get_suggested_days_for_this_employees as $date) {
		            
		            array_push($suggested_day_to_array,$date->format('Y-m-d'));
		        }
		        $get_filled_dates_array = array();
		        $get_filled_dates = Sign_in_out::where('emp_id',$employee->id)->select("date")->get();
		        foreach( $get_filled_dates as $date){
		        	array_push($get_filled_dates_array, $date->date);
		        }
		        $unlisted_dates = array_diff($suggested_day_to_array, $get_filled_dates_array);
		        
		        foreach($unlisted_dates as $date){
		        	$holiday = Helpers::isThisDate($date,"","Holiday",$employee->id);
        			$weekend = Helpers::isThisDate($date,"","Weekend",$employee->id);
        			$leave = Helpers::isThisDate($date,"Accepted","Leave",$employee->id);
        			$first_half_day = Helpers::isThisDate($date,"Accepted","Half Day",$employee->id,"First");
        			$second_half_day = Helpers::isThisDate($date,"Accepted","Half Day",$employee->id,"Second");
        			$suspend = Helpers::isThisDate($date,"","Suspend",$employee->id);

        			if($first_half_day){
        				$profile = "1st_half";
        			}
        			elseif($second_half_day){
        				$profile = "2nd_half";
        			}else{
        				$profile = "normal";
        			}

        			if($holiday) {
        				$status = "Holiday";
        			}
        			elseif($weekend){
        				$status = "Weekend";
        			}
        			elseif($leave){
        				$status = "Leave";
        			}
        			else{
        				if($employee->getProfile->sign_in_req)
        					$status = "Absent";
        				else
        					$status = "Ontime";
        			}

        			if(!$suspend)
        			{
        				$sign_in_out = new Sign_in_out();
	        			$sign_in_out->emp_id = $employee->id;
	        			$sign_in_out->status = $status;
	        			$sign_in_out->date = $date;
	        			$sign_in_out->user_id = 0;

	    				$sign_in_out->created_date = date("Y-m-d H:i:s");
	    				if(!$employee->getProfile->sign_in_req && $status == "Ontime")
	    				{
	    					//make not required sign_in employees attended
	    					$sign_in_out->attended = 1;
	    					if($profile == "1st_half")
	        					$sign_in_out->day_type = "1st_half";
	        				elseif ($profile == "2nd_half")
	        					$sign_in_out->day_type = "2nd_half";
	        				else
	        					$sign_in_out->day_type = "normal";
	    				}
	        			else
	        			{
	        				$sign_in_out->attended = 0;
	        			}

						if(!$employee->getProfile->sign_in_req)
							echo "<p>".$employee->name.", ".$date.", ".$status."<p>";

	        			$sign_in_out->save();
	        			if($status == "Absent" && $employee->getProfile->sign_in_req){
	        				Helpers::penalise($employee->id,$date,"absent",$profile);
	        			}
	        		}
		        }
		        
		        //Delete sign_in record if employee changed to not require sign in today
				if(!$employee->getProfile->sign_in_req)
				{
					$not_req_sign_day = Sign_in_out::whereNotNull('sign_in_time')->where('date', $last_started_day)->where('emp_id',$employee->id)->first();

					if($not_req_sign_day)
					{
						$not_req_sign_day->delete();
						echo "<br />"."sign_in changed from required to not required / ".$last_started_day." / ".$employee->name."<br />"; 
					}
				}
				
		        // handling sign_ins without sign outs
		        if($employee->getProfile->sign_in_req)
		        {
		        	$no_sign_outs = Sign_in_out::whereNotNull('sign_in_time')->whereNull('sign_out_time')->where('date','<=',$last_ended_day)->where('sign_out_notified',0)->where('emp_id',$employee->id)->get();
    		        foreach ($no_sign_outs as $no_sign_out)
    		        {
    		        	Helpers::sendNoSignOutEmail($no_sign_out);
    		        	Helpers::NotifyNoSignOut($no_sign_out) ; 
    		        	$no_sign_out->sign_out_notified = 1;
    		        	$no_sign_out->save();
	        		}
		        }

		        //send reminder signout email 
		        if(($sign_out_reminder==1) && (date("Y-m-d H:i:s")>=$reminder_time))
		        {
		        	$sign_out_reminders = Sign_in_out::whereNotNull('sign_in_time')->whereNull('sign_out_time')->where('date',$last_started_day)->where('sign_out_reminded',0)->where('emp_id',$employee->id)->get();
			        foreach ($sign_out_reminders as $sign_out_reminder)
			        {
			        	Helpers::sendReminderSignOutEmail($sign_out_reminder);
    		        	Helpers::NotifyNoSignOutReminder($sign_out_reminder) ; 


			        	$sign_out_reminder->sign_out_reminded = 1;
			        	$sign_out_reminder->save();
		        	}
		        }

		        //do auto signout 
		        if(($auto_sign_out==1) && (date("Y-m-d H:i:s")>=$auto_sign_out_time))
		        {
		        	$auto_sign_outs = Sign_in_out::whereNotNull('sign_in_time')->whereNull('sign_out_time')->where('date',$last_started_day)->where('auto_signed_out',0)->where('emp_id',$employee->id)->get();
			        foreach ($auto_sign_outs as $sign_out)
			        {
			        	SignInOut::sign_out($auto_sign_out_time,$employee->id,null,1,$sign_out->id);
			        	$sign_out->auto_signed_out = 1;
			        	$sign_out->save();
		        	}
		        }
			}
		}
		
		// handling not taken requests
		// get untaken requests with their corresponding office timezone
		$not_taken_requests = DB::table('requests')
        ->join('users', 'users.id', '=', 'requests.emp_id')
        ->join('offices', 'users.office_id', '=', 'offices.id')
        ->where('requests.taken',0)
        ->where('requests.status',1)
        ->select('requests.*','offices.time_zone')
        ->get();
        // loop through untaken requests
        // dd($not_taken_requests);
		foreach($not_taken_requests as $request){
			// set the default timezone to the office timezone
			date_default_timezone_set($request->time_zone);
			$now = date("Y-m-d H:i:s");
			if(strtotime($now) > strtotime($request->actual_time_to)){
				Helpers::applyRequest($request->id);
			}
		}

		return "Everything is OK";
	}

	public function fixingBug(){
		$get_all_sign_ins = Sign_in_out::get();

		foreach($get_all_sign_ins as $sign_in){
			Helpers::rollbackSignInOut($sign_in->id);
		}

		$employees = DB::table('users')
	        ->join('att_profiles', 'users.att_profile_id', '=', 'att_profiles.id')
	        
	        ->where('att_profiles.sign_in_req',1)
	        ->where('users.admin_show',1)
	        ->select('users.*','att_profiles.sign_in_start_time')
	        ->get();
			foreach($employees as $employee){
				$sign_in_datetime = date("Y-m-d");
				$sign_in_datetime = $sign_in_datetime." ".$employee->sign_in_start_time;
				SignInOut::sign_in($sign_in_datetime,$employee->id);
			}
	}

	public function fixHalfdayBug(){
		$half_days = Req::where('add_info', 'like', '%Half%')->where('status', 2)->get();

		foreach ($half_days as $key => $value) {
			if($value->add_info == 'First Half')
			{
				$value->add_info = 'First';
				$value->save();
			}
			elseif($value->add_info == 'Second Half')
			{
				$value->add_info = 'Second';
				$value->save();
			}
		}
	}

	public function fixSuspensionCronjobBug(){
		$all_offices = Office::where('admin_show',1)->get();
		foreach($all_offices as $office){
			date_default_timezone_set($office->time_zone);
			$office_employees = User::where('office_id',$office->id)->pluck('id');
			//Handling suspended employees
			$suspended_employees = Suspend::whereIn('user_id', $office_employees)->where('admin_show', 1)->get();
			foreach ($suspended_employees as $employee) {
				//check if start date of suspension is equal today then make user suspend
		        if((strtotime($employee->start_date) <= strtotime(date("Y-m-d")) && $employee->end_date == Null) ||
		        (strtotime($employee->start_date) <= strtotime(date("Y-m-d")) && strtotime($employee->end_date) > strtotime(date("Y-m-d"))))
		        {
		        	if($employee->employee->active)
		        	{
			        	$current_employee = User::find($employee->user_id);
			        	$current_employee->active = 0;
			        	$current_employee->save();
			        	
			        	dump($employee->employee->name."   /   ".$employee->employee->active);
		        	}
		        }
			}
			//End handling suspended employees
		}
		dd("stop");
	}

	// public function fixingEmergencyHalfDayBug(){
	// 	$get_not_applied_half_day_requests = Req::where('sub_type', 'Emergency')->where('status', 1)->get();

	// 	foreach($get_not_applied_half_day_requests as $req){
	// 		$sign_in_out = Sign_in_out::where('date', $req->req_day)->where('emp_id',$req->emp_id)->first();
	// 		echo $sign_in_out;
	// 		SignInOut::overRideSignInOut($sign_in_out->id,$sign_in_out->sign_in_time,$sign_in_out->sign_out_time,$sign_in_out->from_home,$req->add_info == 'First'?'1st_half':'2nd_half',$req->sub_type);
	// 		$sign_in_out = Sign_in_out::where('date', $req->req_day)->where('emp_id',$req->emp_id)->first();
	// 		echo $sign_in_out->id;
	// 	}

	// 	$get_half_day_without_sub_type_sign_ins = Sign_in_out::where('day_type', 'like', '%_half%')->whereNull('day_sub_type')->get();
	// 	foreach($get_half_day_without_sub_type_sign_ins as $sign_in){
	// 		$sign_in->day_sub_type="Normal";
	// 		$sign_in->save();
	// 		echo $sign_in->id;
	// 	}

	// }
}
