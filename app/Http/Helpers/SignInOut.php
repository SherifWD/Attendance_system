<?php

namespace App\Http\Helpers;
use App\Http\Helpers\Helpers;

use App\Http\Requests;
use App\Sign_in_out;
use Auth;
use App\Penalty;
use App\Req;
use DB;
use App\User;
use App\Att_profile;
use Mail;
use App\Location  ;
use App\EmployeeWorkdayLocation  ;

 class SignInOut
{   
    //called in accept permission
    public static function sign_in($dateTime="now", $user_id, $home="", $day_type="", $day_sub_type="", $sign_in_lng=null, $sign_in_lat=null, $sign_in_ip=null, $is_edit=0, $location=null)
    {
        // $location is the location comes with real sign in request
        // $sign_in_lng & $sign_in_lat are the location saved with sign_in in case of override
        // dd($sign_in_lng, $sign_in_lat, $sign_in_ip, $location);
        $user = User::find($user_id);
        $day_data = Helpers::getFullDayData($dateTime,$user_id);
        date_default_timezone_set($user->getOffice->time_zone);
        if( $dateTime=="now")
        {
            $dateTime = date("Y-m-d H:i:s");
        }
                
        $from_home = 0;
        $profile_type = "normal";

        // validate if the user starts at is not after this datetime
        if(strtotime($user->starts_at) > strtotime($dateTime))
        {
            $data = [];
            $data['status'] = 'error';
            $data['page'] = 'none';
            $data['msg'] = "You can not sign in before ".$user->starts_at.", Please check with your HR";
            return $data;    
        }

        //check if this day is holiday or weekend unless the user is allowed to work on weekends and holidays; has profile for weekends and holidays
        $holiday = Helpers::isThisDate($day_data['start_of_day'],"","Holiday",$user_id);
        $weekend = Helpers::isThisDate($day_data['start_of_day'],"","Weekend",$user_id);
        if($holiday || $weekend)
        {
            $work_on_holiday_profile = Helpers::getProfile($user_id,"normal")->work_on_holiday_profile_id;
            $can_sign_in = Att_profile::where("id", $work_on_holiday_profile)->value('sign_in_req');

            if($can_sign_in==1) 
                $profile_type = "holiday";
            else
            {
                $data = [];
                $data['status'] = 'error';
                $data['page'] = 'none';
                $data['msg'] = "You cant work on this day (Weekend or Holiday)";
                return $data;
            }
        }
            
        
        //Validate if this day is a half day
        $half_day = Helpers::isThisDate($day_data['start_of_day'],"Accepted","Half Day",$user_id);
        if($half_day)
        {
            $first_half = Helpers::isThisDate($day_data['start_of_day'],"Accepted","Half Day",$user_id,"First");

            if($first_half)
            {
                //First half
                $profile_type="1st_half";
            }
            else
            {
                //Second Half
                $profile_type="2nd_half";
            }
        }

        // overwrite the profile type if this login is edited from the hr not a normal login
        if($day_type != "")
        {
            $profile_type=$day_type;    
        }

        // Validate Within Workday Hours
        $within_workday = Helpers::isWithinWorkDay($dateTime,$user_id,$profile_type);
        if(!$within_workday['status'])
        {
            $data = [];
            $data['status'] = 'error';
            $data['page'] = 'none';
            $data['msg'] = "You are out of the workday hours";
            return  $data;
        }

        // Validate Already signed in this day
        if(Helpers::alreadySignedIn($dateTime,$user_id))
        {
            $data = [];
            $data['status'] = 'error';
            $data['page'] = 'none';
            $data['msg'] = "You signed in before in this day";
            return  $data;
        }



        //Validate if this day is Work From Home Day
        $Can_Work_From_Home = Helpers::canWorkFromHomeOnThisDay($day_data['start_of_day'],$user_id);
        if($Can_Work_From_Home)
        {
            $from_home = 1;
        }
        // overwrite the work from home status if this login is edited from the hr not a normal login
        if($home !== "")
        {
            $from_home = $home;    
        }


        //Sign in Location Validation
        

        if($is_edit == 0 && !$user ->getProfile ->remote_sign_in && !$from_home){

            $msg = array() ;

            $signed_in = false ; 
            
            if($user ->getProfile ->sign_in_from_office_ips){

                if(!Helpers::validSignInIP($user ->att_profile_id,  request() ->ip()))
                   
                   array_push($msg, 'Invalid IP Address')  ; 
               else 
                    $signed_in = true ;             
            }

            if($user ->getProfile ->sign_in_from_office_geolocation && !$signed_in){



                if(empty($location ['lng'] )|| empty($location ['lat'] ) && !$signed_in)
                    return ([
                        'status' => 'error',
                        'msg' => 'Please sign in from the mobile app',
                    ]) ; 

            
                    if($user ->getProfile ->allow_locations_custom_override && !$signed_in){

                        //Allow custom override .

                        $workday = date("l",strtotime($day_data ['start_of_day']));
                        $workday_locations = EmployeeWorkdayLocation::where('emp_id', $user ->id) ->where('workday', $workday)->join('locations', 'employee_workday_locations.location_id', 'locations.id')->get(['lng', 'lat', 'max_distance', 'name']) ; 

                        if(count($workday_locations) > 0) {


                            if(!Helpers::isValidWorkdayLocation($user, $location, $day_data ['start_of_day'])) {

                                array_push($msg, 'Invalid Workday Location')  ; 

                            }else $signed_in = true ; 


                        }else {

                            if(!Helpers::isValidOfficeLocation($user, $location)){
                                array_push($msg, 'Invalid Office Location')  ; 

                            }else $signed_in = true ; 

                        }


                    }else{

                       if(!Helpers::isValidOfficeLocation($user, $location)){
                        array_push($msg, 'Invalid Office Location')  ; 

                    }else $signed_in = true ; 

                    }

                }

                if(!$signed_in){
                    $data ['status'] = 'error' ;
                    $data ['msg']  = 'Invalid Location' ;
                    // $data ['msg']  = implode(',', $msg) ;

                   return ($data) ;           
               }

        }                

        $profile = Helpers::getProfile($user_id,$profile_type);

        $day_limits = Helpers::getDayLimits($dateTime ,$user_id,$profile_type);
        $start_of_day = Helpers::addIntervalToDate($day_limits['start_of_day'],$profile->time_allowed_before_sign_in,"subtract");
        $day_limitsDate = date("Y-m-d",strtotime($day_limits['start_of_day']));
        $day_limitsTime = date("H:i:s",strtotime($day_limits['start_of_day']));

        // get absolute times without dates
        $sign_in_start_time = $profile->sign_in_start_time;
        $sign_in_end_time = $profile->sign_in_end_time;
        $sign_in_end_permissibility_time = Helpers::addIntervalToTime($profile->sign_in_end_time,$profile->max_lateness_permissibility,"Add");
        $minor_tardiness_end_time = Helpers::addIntervalToTime($profile->sign_in_end_time,$profile->minor_tardiness_range,"Add");
        $major_tardiness_end_time = Helpers::addIntervalToTime($minor_tardiness_end_time,$profile->major_tardiness_range,"Add");

        // adding dates to times
        $sign_in_start_time = Helpers::timeToDateTime($day_limitsTime,$sign_in_start_time,$day_limitsDate);
        $sign_in_end_time = Helpers::timeToDateTime($day_limitsTime,$sign_in_end_time,$day_limitsDate);
        $sign_in_end_permissibility_time = Helpers::timeToDateTime($day_limitsTime,$sign_in_end_permissibility_time,$day_limitsDate);
        $minor_tardiness_end_time = Helpers::timeToDateTime($day_limitsTime,$minor_tardiness_end_time,$day_limitsDate);
        $major_tardiness_end_time = Helpers::timeToDateTime($day_limitsTime,$major_tardiness_end_time,$day_limitsDate);
        
        // check if this date is an accepted  leave
        $accepted_leave = Helpers::isThisDate($sign_in_start_time,"Accepted","Leave",$user_id,"");
        if($accepted_leave)
        {
            Helpers::removeLeavesFromSignin($user_id,$sign_in_start_time);
        }

        // check if this date has an accepted  permission
        $accepted_permissions = Helpers::getAcceptedPermissionsOfSignin($dateTime,$user_id,'start_of_day');
        foreach ($accepted_permissions as $key => $accepted_permission)
        {
            $accepted_permission->taken = 1;
            $accepted_permission->save();
            $dateTime = Helpers::applyPermissionOnSignin($accepted_permission,$dateTime,'start_of_day');
            if(strtotime($dateTime) < strtotime($day_limits['start_of_day']))
            {
                $dateTime =  $day_limits['start_of_day'];   
            }
        }

        // -------------------- User is allowed to sign intdiv(dividend, divisor)
        $sign_in = new Sign_in_out();
        $sign_in->emp_id = $user_id;
        $sign_in->date = $sign_in_start_time;
        if($sign_in_ip)
            $sign_in->sign_in_ip_address = $sign_in_ip; 
        else
            $sign_in->sign_in_ip_address = request()->ip(); 
        

        //Storing sign in location .
        if(!empty($location ['lng']) && !empty($location ['lng'])){

            $sign_in ->sign_in_lng = $location ['lng'] ; 
            $sign_in ->sign_in_lat = $location ['lat'] ; 
        }
        else
        {
            $sign_in->sign_in_lng = $sign_in_lng; 
            $sign_in->sign_in_lat = $sign_in_lat; 
        }

        if(Auth::user())
        {
            $sign_in->user_id = Auth::user()->id;
        }
        else
        {
            $sign_in->user_id = 0;
        }

        $sign_in->created_date = date("Y-m-d H:i:s");
        
        //save (1)  to get sign_in->id in apply penalties 
        $sign_in->save();

        $sign_in_recorded_time = $dateTime;

        if(strtotime($dateTime) >= strtotime($start_of_day)  && strtotime($dateTime) <= strtotime($sign_in_start_time))
        {
            // sign in abl el ma3ad el   maqbool
            $status = "Ontime";
            $early_late ="Before";
            $early_late_interval = Helpers::timeDifference($dateTime,$sign_in_start_time); 
            $sign_in_recorded_time = $sign_in_start_time;
            $penalties = Null;
        }

        if(strtotime($dateTime) > strtotime($sign_in_start_time)  && strtotime($dateTime) <= strtotime($sign_in_end_time))
        {
            // within interval
            $status = "Ontime";
            $early_late =Null;
            $early_late_interval = Null; 
            $penalties = Null;
        }

        if(strtotime($dateTime) > strtotime($sign_in_end_time)  && strtotime($dateTime) <= strtotime($sign_in_end_permissibility_time))
        {
            // within permissibility
            $status = "Ontime";
            $early_late ="After";
            $early_late_interval =  Helpers::timeDifference($dateTime,$sign_in_end_time);
            $penalties = Null;
        }

        if(strtotime($dateTime) > strtotime($sign_in_end_permissibility_time)  && strtotime($dateTime) <= strtotime($minor_tardiness_end_time))
        {
            // within Minor tardiness
            $status = "Minor Tardiness";
            $early_late ="After";
            $early_late_interval = Helpers::timeDifference($dateTime,$sign_in_end_time); // lazem nerga3 lel 7etta de
            //Penalty handling
            Helpers::penalise($user_id,$sign_in_start_time,"minor",$profile_type);
        }

        if(strtotime($dateTime) > strtotime($minor_tardiness_end_time)  && strtotime($dateTime) <= strtotime($major_tardiness_end_time))
        {
            // within major tardiness
            $status = "Major Tardiness";
            $early_late ="After";
            $early_late_interval = Helpers::timeDifference($dateTime,$sign_in_end_time); 
            //Penalty handling
            Helpers::penalise($user_id,$sign_in_start_time,"major",$profile_type);
        }

        if(strtotime($dateTime) > strtotime($major_tardiness_end_time)  && strtotime($dateTime) <= strtotime($day_limits['end_of_day']))
        {
            //  outside sign in interval
            $status = "Absent";
            $early_late ="After";
            $early_late_interval = Helpers::timeDifference($dateTime,$sign_in_end_time); 
            //Penalty handling
            Helpers::penalise($user_id,$sign_in_start_time,"absent",$profile_type);
        }

        if($early_late =="After")
        {
            $calculated_sign_out_time = Helpers::addIntervalToDate($day_data['sign_in_end_datetime'],$profile->work_hours,"Add");
        }
        else
        {
            $calculated_sign_out_time = Helpers::addIntervalToDate($sign_in_recorded_time,$profile->work_hours,"Add");
        }
        
        //$sign_in->emp_id = $user_id;
        //$sign_in->date = $sign_in_start_time;
        if($sign_in->getEmployee->getProfile->sign_in_req)
        {
            $sign_in->sign_in_time = $sign_in_recorded_time;
            $sign_in->early_late = $early_late;
            $sign_in->early_late_time = $early_late_interval;
            $sign_in->calculated_min_sign_out_time = $calculated_sign_out_time;
        }

        $sign_in->status = $status;
        
        $sign_in->day_type = $profile_type;
        $sign_in->day_sub_type = $day_sub_type;
        $sign_in->from_home = $from_home;
        //save (2) after complete record data 
        $sign_in->save();

        Helpers::NotifySignIn($sign_in) ; 

        //bug: sign_in_time is (null), then send email with bug details
        if(!$sign_in_recorded_time)
        {
            $bugs_data = [];
            $bugs_data['dateTime'] = $dateTime;
            $bugs_data['now'] = date("Y-m-d H:i:s");
            $bugs_data['emp_id'] = $user_id;
            $bugs_data['date'] = $sign_in_start_time;
            $bugs_data['created_date'] = $sign_in->created_date;
            $bugs_data['user_id'] = $sign_in->user_id;
            $bugs_data['sign_in_id'] = $sign_in->id;
            $bugs_data['sign_in_time'] = $sign_in_recorded_time;
            $bugs_data['status'] = $status;
            $bugs_data['early_late'] = $early_late;
            $bugs_data['early_late_time'] = $early_late_interval;
            $bugs_data['day_type'] = $profile_type;
            $bugs_data['from_home'] = $from_home;
            $bugs_data['calculated_min_sign_out_time'] = $calculated_sign_out_time;

            Mail::send('emails.sign_in_null_bug', ['bugs_data' => $bugs_data  ], function ($m){
            $m->from('notifications@arabiclocalizer.info', 'Arabic Localizer');
            $m->to('aelzarka@arabiclocalizer.com')->subject('Sign In With Null Sign In Time');
            }); 
        }
        

        // if user is working from home mark request as taken so that he cannot cancel it
        if($from_home == 1)
        {
            
            $request = Req::where('emp_id',$user_id)->where('type','Home')->where('req_day',date('Y-m-d', strtotime($sign_in ->date)))->first();
            if($request)
            {
                
                $request->taken =1;
                $request->save();
            }
        }

        $data = [];
        $data['status'] = 'success';
        $data['page'] = 'none';
        $data['confirm'] = $from_home;
        $data['confirm_msg'] = 'Are you working from home?';
        $data['route'] = "/admin/sign_in_out/dismissWorkFromHome";

        $data['msg'] = "Done";
        return $data;
    }

    public static function sign_out($dateTime,$user_id,$sign_in_by,$forceConfirm=1, $sign_in_out_id)
    {
        $user = User::find($user_id);
        date_default_timezone_set($user->getOffice->time_zone);
        if($sign_in_by == 'employee')
        {
            $sign_in = Sign_in_out::where('emp_id',$user_id)->whereNull('sign_out_time')->orderBy('date','desc')->first();
        }
        else if($sign_in_out_id)
        {
            $sign_in = Sign_in_out::where('id',$sign_in_out_id)->first();
        }
        else
        {
            $sign_in = Sign_in_out::where('emp_id',$user_id)->whereNull('sign_out_time')->orderBy('id','desc')->first();
        }
        
        // check if this date has an accepted  permission
        $accepted_permissions = Helpers::getAcceptedPermissionsOfSignin($dateTime,$user_id,'end_of_day');
        foreach ($accepted_permissions as $key => $accepted_permission)
        {
            $accepted_permission->taken = 1;
            $accepted_permission->save();
            $dateTime = Helpers::applyPermissionOnSignin($accepted_permission,$dateTime,'end_of_day');
        }

        $day_data = Helpers::getFullDayData($dateTime,$user_id,$sign_in->day_type);
        if($dateTime=="now")
        {
            $dateTime = date("Y-m-d H:i:s");
        }

        if($forceConfirm < 2 )
        {
            // validate if the user is signing out before the calculated sign out time
            //forceConfirm variable to check if user confirm signout early or no
            if((strtotime($sign_in->calculated_min_sign_out_time) > strtotime($dateTime)) && $forceConfirm == 0 )
            {
                $data = [];
                $data['status'] = 'success';
                $data['page'] = 'none';
                $data['confirm'] = $forceConfirm;
                $data['confirm_msg'] = "You are signing out before the assumed end of your workday, Are you sure you want to continue?";
                $data['route'] = "/admin/sign_in_out/sign_out";
                $data['msg'] = "Done";
                return $data;
            }

            $attended = 1;        
            $profile = Helpers::getProfile($user_id,$sign_in->day_type);
            // Check if the user will be considered absent or not
            $considered_absent_before = Helpers::addIntervalToDate($sign_in->calculated_min_sign_out_time,$profile->sign_out_cuttoff_time,"Subtract");
            
            // user signing out before the cuttoff time and will be considered absent
            if(strtotime($dateTime) < strtotime($considered_absent_before) )
            {
                $attended = 0;  
                Helpers::penalise($user_id,$sign_in->date,"absent",$sign_in->day_type);  
            }

            if(strtotime($dateTime) > strtotime($considered_absent_before) && strtotime($dateTime) < strtotime($sign_in->calculated_min_sign_out_time))
            {
                Helpers::penalise($user_id,$sign_in->date,"early signout",$sign_in->day_type);
            }

            $dayLimits = Helpers::getDayLimits($sign_in->sign_in_time,$user_id,$sign_in->day_type);
            $end_of_day_dateTime = $dayLimits['end_of_day'];
            
            if(strtotime($dateTime) >= strtotime($sign_in->calculated_min_sign_out_time) &&  strtotime($dateTime) <= strtotime($end_of_day_dateTime))
            {
                // This user is allowed to have overtime
                if($profile->overtime_permissible == 1)
                {
                    $overtime = Helpers::subtractDates($dateTime,$sign_in->calculated_min_sign_out_time);
                    $dont_calculate_overtime_before = Helpers::addIntervalToDate($sign_in->calculated_min_sign_out_time,$profile->min_overtime_cuttoff,"Add");
                    // if the user exceeded the start time of starting calculating overtime
                    if(strtotime($dateTime) >= strtotime($dont_calculate_overtime_before))
                    {
                        $overtime_has_limit = $profile->overtime_limit;
                        // if there is a limit to the overtime
                        if($overtime_has_limit == 1)
                        {
                            $daily_limit_in_seconds = Helpers::timeToDateTimeWithDate("1989-06-18",$profile->max_overtime_per_day);
                            $over_time_in_seconds = Helpers::timeToDateTimeWithDate("1989-06-18",$overtime);
                            if(strtotime($daily_limit_in_seconds) < strtotime($over_time_in_seconds))
                            {
                                $overtime = Helpers::overtimeSecondsToTime($daily_limit_in_seconds);
                            }  
                            $over_time_in_seconds = Helpers::timeToSeconds($overtime);

                            $remaining_monthly_overtime = Helpers::getRemainingOvertime($user_id,date("Y-m-d",strtotime($sign_in->date)));
                            $remaining_monthly_overtime_in_seconds = Helpers::timeToSeconds($remaining_monthly_overtime);
                            if(strtotime($over_time_in_seconds) > strtotime($remaining_monthly_overtime_in_seconds))
                            {
                                $overtime = Helpers::overtimeSecondsToTime($remaining_monthly_overtime_in_seconds);
                            } 
                        }

                        $overtime_interval = $overtime;
                        $overtime = new Req();
                        $overtime->sign_in_id = $sign_in->id;
                        $overtime->req_day = $sign_in->date;
                        $overtime->emp_id = $user_id;
                        $overtime->interval_in_time = $overtime_interval;
                        $overtime->type = "Overtime";
                        $overtime->save();
                        Helpers::sendReqEmail($overtime);
                        Helpers::NotifyNewRequest($overtime);
                    }
                } 
            }

            if(strtotime($dateTime) > strtotime($end_of_day_dateTime))
            {
                $bugs_data = [];
                $bugs_data['dateTime'] = $dateTime;
                $bugs_data['now'] = date("Y-m-d H:i:s");
                $bugs_data['end_of_day_dateTime'] = $end_of_day_dateTime; 

                Mail::send('emails.menna_bug', ['bugs_data' => $bugs_data  ], function ($m){
                $m->from('notifications@arabiclocalizer.info', 'Arabic Localizer');
                $m->to('mabouelsaadat@arabiclocalizer.com')->subject(' You can not sign out outside the permissible workday');
                }); 

                $data = [];
                $data['status'] = 'error';
                $data['page'] = 'none';
                $data['confirm'] = 1;
                $data['msg'] = "You can not sign out outside the permissible workday";
                return $data;
            }

            $sign_in->sign_out_time = $dateTime;
            $sign_in->attended = $attended;
            $sign_in->save();
            Helpers::NotifySignOut($sign_in) ; 

            
            if(($sign_in->sign_out_time == '0000-00-00 00:00:00') || (!$sign_in->sign_out_time))
            {
                $bugs_data = [];
                $bugs_data['dateTime'] = $dateTime;
                $bugs_data['now'] = date("Y-m-d H:i:s");
                $bugs_data['end_of_day_dateTime'] = '122';
                $bugs_data['user_id'] = $user_id;
                $bugs_data['sign_in_by'] = $sign_in_by;
                $bugs_data['sign_out_time'] =$sign_in->sign_out_time;
                $bugs_data['sign_in_id'] = $sign_in->id;
                Mail::send('emails.menna_bug', ['bugs_data' => $bugs_data  ], function ($m) {
                $m->from('notifications@arabiclocalizer.info', 'Arabic Localizer');
                $m->to('aelzarka@arabiclocalizer.com')->subject('$dateTime = 0000-00-00 00:00:00');
                });  
            }

            $data ['status'] = 'success' ; 
            $data ['msg'] = 'Done' ; 
            return $data  ;
        }
    }

    public static function overRideSignInOut($sign_in_id,$sign_in_time,$sign_out_time,$home="",$day_type="",$day_sub_type="")
    {
        $sign_in = Sign_in_out::find($sign_in_id);
        $sign_in_lng = $sign_in->sign_in_lng;
        $sign_in_lat = $sign_in->sign_in_lat;
        $sign_in_ip = $sign_in->sign_in_ip_address;

        if(!$sign_in->getEmployee->getProfile->sign_in_req)
            $sign_in_time=$sign_in->date;

        Helpers::rollbackSignInOut($sign_in_id);        
        SignInOut::sign_in($sign_in_time, $sign_in->emp_id, $home, $day_type, $day_sub_type, $sign_in_lng, $sign_in_lat, $sign_in_ip, 1);

        //get new sign in out id
        $new_sign_in_out_id = Sign_in_out::where('emp_id',$sign_in->emp_id)->where('date',$sign_in->date)->value('id');
        
        if($sign_out_time)
        {
            SignInOut::sign_out($sign_out_time,$sign_in->emp_id,null,1,$new_sign_in_out_id);
        }
        return true;     
    }
}
