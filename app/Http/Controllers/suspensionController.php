<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Helpers\Helpers;
use Auth;
use App\User;
use DB;
use App\Suspend;
use App\Sign_in_out;
use App\Office;
use DateTime;
use Carbon\CarbonPeriod;
use Hash;

class suspensionController extends Controller
{
    public function __construct(){
        
            $this->logged_user = auth() ->user();
            
	}

    public function index()
    {
        // bussiness partner
        if ($this->logged_user->role_id == 1)
        {
            $suspensions = Suspend::where('users.company_id',$this->logged_user->company_id) 
            ->where('suspension.admin_show',1)
            ->orderBy('suspension.start_date','desc')
            ->join('users', 'users.id', '=', 'suspension.user_id')
            ->select('suspension.*','users.name')
            ->get();  
        }
        else
        {
            $suspensions = Suspend::where('users.office_id',$this->logged_user->office_id)
            ->where('suspension.admin_show',1)
            ->orderBy('suspension.start_date','desc')
            ->join('users', 'users.id', '=', 'suspension.user_id')
            ->select('suspension.*','users.name')
            ->get();
        }
        
        $data = [];
        $data['partialView'] = 'suspensions.list';
        $data['suspensions'] = $suspensions;
        
        return view('suspensions.base', $data);
    }

    public function init($user_id=null)
    {
    	$suspension = new Suspend();

        //if click suspend button from employee page
        if(!empty($user_id))
            $suspension->user_id = $user_id;

    	$suspension->save();

    	return redirect('/admin/suspension/'.$suspension->id.'/edit');
    }

    public function edit($id)
    {
    	$suspension =  Suspend::find($id);
    	
        //get current employee if form is edit form
        $currentEmployee = User::find($suspension->user_id);
        
        //get all allowed employee to the admin if form is add new suspension
        // Non business partner
        if($this->logged_user->office_id !=0)
        {
            $employees = User::where('admin_show',1)->where('company_id',$this->logged_user->company_id)->where('office_id',$this->logged_user->office_id)->orderBy('name', 'asc')->get();

            if($this->logged_user->role_id == 3)
            {
                $employees_copied_manager=Managers_employee::where("manager_id",$this->logged_user->id)->pluck("employee_id");

                // dd($employees_copied_manager);

                $employees = User::where('admin_show',1)->where('company_id',$this->logged_user->company_id)->where('office_id',$this->logged_user->office_id)
                     ->whereIn('id',$employees_copied_manager)->orWhere('manager_id',$this->logged_user->id)->orderBy('name', 'asc')->get();
            }
        }
        // business partner
        else
        {
            $employees = User::where('admin_show',1)->where('company_id',$this->logged_user->company_id)->orderBy('name', 'asc')->get();
        }

        $data = [];
        $data['employees'] = $employees; 
        $data['currentEmployee'] = $currentEmployee; 
        $data['suspension'] = $suspension;
        $data['partialView'] = 'suspensions.form';

        return view('suspensions.base', $data);
    }
    
    public function save(Request $request)
    {
        //if route called from employee, return back to employee list, 
        //else return back to suspension list
        $referrer_url = $request->headers->get('referer');
        $removed_url = "http://".$request->getHttpHost()."/admin/suspension/init";
        $new = str_replace($removed_url, "",$referrer_url);
        // "http://attendance/admin/suspension/init/95" ===> called from employees list
        // "http://attendance/admin/suspension/init" ===> called from suspension list
        if(empty($new))
            $page = "/admin/suspension/";
        else
            $page = "/admin/employees/";

        //get the request array from posted form
        $data = $request->input();

        //get the record to update data 
        $suspension = Suspend::find($data['id']);

        //insert employee id if this is a new record not edit existing record
        if(!$suspension->user_id)
        {
            $suspension->user_id=$data['suspended_employee'];
            $suspension->save();
        }

        //set timezone to office of employee
        $employee = User::where('id',$suspension->user_id)->first();
        $emp_office = $employee->office_id;
        $emp_start_at = $employee->starts_at;
        $emp_time_zone = Office::where('id',$emp_office)->value('time_zone');
        date_default_timezone_set($emp_time_zone);

        //get requested interval
        $req_date_from = date("d-m-Y",strtotime($request['suspend_from']));
        $req_date_to = date("d-m-Y",strtotime($request['suspend_to']));
        $req_interval = CarbonPeriod::create($req_date_from, $req_date_to);
        $req_array = [];
        foreach($req_interval as $date)                 
            $req_array[] = $date->format('d-m-Y'); 
        // dump($req_array); 

        if(strtotime($data['suspend_from'])<strtotime($emp_start_at))
        {
            $result = [];
            $result['status'] = 'error';
            $result['msg'] = 'The employee was not start working at this data';
            return response()->json($result);  
        }

        //if requested end date is set
        if(strtotime($data['suspend_to'])!="") 
        {
            //1- check if suspend_from date is before suspend_end date 
            if(strtotime($data['suspend_to']) < strtotime($data['suspend_from']))
            {
                $result = [];
                $result['status'] = 'error';
                $result['page'] = 'none';
                $result['msg'] = "The suspension end time is before the suspension start time";
                return response()->json($result);  
            }
            //2- check if suspend_from date is equal to the suspend_to date
            if(strtotime($data['suspend_from']) == strtotime($data['suspend_to']))
            {
                $result = [];
                $result['status'] = 'error';
                $result['msg'] = 'The suspension end time cannot equal to the suspension start time';
                return response()->json($result);  
            }
        }

        //get past suspension periods of employee
        $user_suspension_period = Suspend::where('user_id',$suspension->user_id)->where('admin_show',1)->where('id','!=',$suspension->id)->get();
       
        //loop on all exisiting suspension periods
        foreach ($user_suspension_period as $last)
        {
            $current_date_from = date("d-m-Y",strtotime($last->start_date));
            $current_date_to = date("d-m-Y",strtotime($last->end_date));
            $current_interval = CarbonPeriod::create($current_date_from, $current_date_to);
            $current_array = [];
            foreach($current_interval as $date)              
                $current_array[] = $date->format('d-m-Y'); 

            if(strtotime($last['end_date']))
            {
                if((!empty(array_diff($current_array,$req_array)) && $current_array!=array_diff($current_array,$req_array))
                    ||
                (!empty(array_diff($req_array,$current_array)) && $req_array!=array_diff($req_array,$current_array)))
                {
                    $result = [];
                    $result['status'] = 'error';
                    $result['msg'] = 'The requested suspend interval intersects with an existing suspension period';
                    return response()->json($result);  
                }
                else
                {
                    if((strtotime($data['suspend_from']) <= strtotime($last['start_date']) && strtotime($data['suspend_to'])=="")
                        ||
                        (strtotime($data['suspend_from'])>= strtotime($last['start_date']) 
                            &&
                        strtotime($data['suspend_from'])<= strtotime($last['end_date']) )
                    )
                    {
                        $result = [];
                        $result['status'] = 'error';
                        $result['msg'] = 'The requested suspend interval intersects with an existing suspension period';
                        return response()->json($result);  
                    }
                }
            }
            else
            {
                //check if there is an open suspension period starts before the requested period
                if(strtotime($data['suspend_from']) >= strtotime($last['start_date']))
                {
                        $result = [];
                        $result['status'] = 'error';
                        $result['msg'] = 'There is an open suspension period starts before this suspend start date, please close it first';
                        return response()->json($result);  
                }
                if(
                    (strtotime($data['suspend_from']) < strtotime($last['start_date'])) &&
                     (empty(strtotime($last['end_date'])))  &&
                     (empty(strtotime($data['suspend_to']))) 
                 )
                {
                    $result = [];
                    $result['status'] = 'error';
                    $result['msg'] = 'There is an open suspension period starts after this suspend start date, please add end date first';
                    return response()->json($result);  
                }
            }
        } 

        //get last sign in of employee
        $last_day_sign_in = Sign_in_out::where('emp_id',$suspension->user_id)->orderBy('date', 'desc')->value('date');

        //check if suspend_from date is before last sign in date of employee
        if(strtotime($data['suspend_from']) <= strtotime($last_day_sign_in))
        {
            $result = [];
            $result['id']=$data['id'];
            $result['suspend_from']=$data['suspend_from'];
            $result['suspend_to']=$data['suspend_to'];
            $result['suspended_employee']=$suspension->user_id;
            $result['status'] = 'error';
            $result['msg'] = 'none';
            $result['parameters'] = [$result['id'],$result['suspend_from'],$result['suspend_to'],$result['suspended_employee']];
            $result['action_chain'] = 'Run function:confirmSuspension,Toaster:false';
            return response()->json($result);  
        }

        //insert date after formating in database
        $suspension->start_date =  date("Y-m-d",strtotime($data['suspend_from']));
        if(strtotime($data['suspend_to'])!="") 
            $suspension->end_date = date("Y-m-d",strtotime($data['suspend_to']));
        $suspension->admin_show = 1;
        //$suspension->added_by_id = $this->logged_user->id;
        
        if($suspension->save())
        {
            //update user record set active=0 if today is in requested suspension period or equal its start date 
            if((strtotime($suspension->start_date) <= strtotime(date("Y-m-d")))
                && ((strtotime($suspension->end_date) >= strtotime(date("Y-m-d"))) || $suspension->end_date==""))
            {
                $employee->active = 0;
                $employee->save();
            }

            $result = [];
            $result['status'] = 'success';
            $result['page'] = $page;
            $result['msg'] = "Saved Successfully";
            return response()->json($result);  
        }
        else
        {
        	$result = [];
            $result['status'] = 'error';
            $result['page'] = 'none';
            $result['msg'] = "There was an error";
            return response()->json($result);  
        }
    }

    public function deleteConflictSignInOut(Request $request)
    {  
        //check if password is true
        $password = User::where('id',$this->logged_user->id)->value('password');

        // if($request['password']!=$password->dec_password)
        if(!Hash::check($request['password'], $password))
        {
            $result = [];
            $result['status'] = 'error';
            $result['page'] = 'none';
            $result['msg'] = "Password is wrong";
            return response()->json($result);  
        }

        //get the suspend record to update data 
        $suspension = Suspend::find($request['id']);

        //set timezone to office of employee
        $employee = User::where('id',$suspension->user_id);
        $emp_office = $employee->value('office_id');
        $emp_start_at = $employee->value('starts_at');
        $emp_time_zone = Office::where('id',$emp_office)->value('time_zone');
        date_default_timezone_set($emp_time_zone);

        //get sign in records that intersect with choosen period
        if($request['suspend_to']=="")
        {
            $get_all_included_sign_ins = Sign_in_out::where('emp_id',$request['emp_id'])->where('date','>=', date("Y-m-d",strtotime($request['suspend_from'])))->get();
        }
        else
        {
            $get_all_included_sign_ins = Sign_in_out::where('emp_id',$request['emp_id'])->whereBetween('date', [date("Y-m-d",strtotime($request['suspend_from'])), date("Y-m-d",strtotime($request['suspend_to']))])->get();
        }

        //rollback sign in out in requested suspend dates
        foreach($get_all_included_sign_ins as $sign_in)
        {
            Helpers::rollbackSignInOut($sign_in->id);
        }


        //insert date after formatting in database
        $suspension->start_date =  date("Y-m-d",strtotime($request['suspend_from']));
        if(strtotime($request['suspend_to'])!="") 
            $suspension->end_date = date("Y-m-d",strtotime($request['suspend_to']));
        $suspension->admin_show = 1;
        //$suspension->added_by_id = $this->logged_user->id;
        
        if($suspension->save())
        {
            //update user record set active=0 if today is in requested suspension period or equal its start date 
            if((strtotime($suspension->start_date) <= strtotime(date("Y-m-d")))
                && ((strtotime($suspension->end_date) >= strtotime(date("Y-m-d"))) || $suspension->end_date==""))
            {
                $current_employee = User::find($suspension->user_id);
                $current_employee->active = 0;
                $current_employee->save();
            }

            $result = [];
            $result['status'] = 'success';
            $result['page'] = '/admin/suspension/';
            $result['msg'] = "Saved Successfully";
            return response()->json($result);  
        }
        else
        {
            $result = [];
            $result['status'] = 'error';
            $result['page'] = 'none';
            $result['msg'] = "There was an error";
            return response()->json($result);  
        }
    }
  
    public function checkBeforeDelete(Request $request)
    {   
        // dd($request->input());
        $suspension = Suspend::find($request['id']);

        //set timezone to office of employee
        $employee = User::where('id',$suspension->user_id);
        $emp_office = $employee->value('office_id');
        $emp_start_at = $employee->value('starts_at');
        $emp_time_zone = Office::where('id',$emp_office)->value('time_zone');
        date_default_timezone_set($emp_time_zone);

        $user = User::find($suspension->user_id);

        if($user->getProfile->sign_in_req == 1)
        {
            $last_day_sign_in = Sign_in_out::where('emp_id',$suspension->user_id)->orderBy('date', 'desc')->value('date');   
            if($last_day_sign_in > $suspension->start_date || strtotime(date("Y-m-d")) > strtotime($suspension->start_date))
            {
                $result = [];
                $result['status'] = 'confirm';
                $result['page'] = 'none';
                $result['msg'] = "There are penalties";
                return response()->json($result);  
            }
        }
        $result = [];
        $result['status'] = 'confirmed';
        return response()->json($result);  
    }

    public function addPenaltiesInDeletedDays(Request $request)
    {
        //check if password is true
        $password = User::where('id',$this->logged_user->id)->select('dec_password')->first();;

        if($request['password']!=$password->dec_password)
        {
            $result = [];
            $result['status'] = 'error';
            $result['page'] = 'none';
            $result['msg'] = "Password is wrong";
            return response()->json($result);  
        }

        //get the suspend record to update data 
        $suspension = Suspend::find($request['id']);

        //set timezone to office of employee
        $employee = User::where('id',$suspension->user_id);
        $emp_office = $employee->value('office_id');
        $emp_start_at = $employee->value('starts_at');
        $emp_time_zone = Office::where('id',$emp_office)->value('time_zone');
        date_default_timezone_set($emp_time_zone);

        $user = User::find($suspension->user_id);

        if($user->getProfile->sign_in_req == 1)
        {
            $last_day_sign_in = Sign_in_out::where('emp_id',$suspension->user_id)->orderBy('date', 'desc')->value('date');   
            if(
                (($last_day_sign_in > $suspension->start_date) && ($suspension->end_date!=""))
                 || 
                (strtotime(date("Y-m-d")) > strtotime($suspension->start_date))
            )
            {
                $date = $suspension->start_date;
                if(!empty($suspension->end_date))
                    $end = $suspension->end_date;
                else
                    $end = date("Y-m-d");
                // if(
                //     (empty($suspension->end_date)) && 
                //     (strtotime($suspension->start_date) > strtotime(date("Y-m-d")))
                // )
                //get requested interval

                $req_date_from = date("d-m-Y",strtotime($date));
                $req_date_to = date("d-m-Y",strtotime($end));
                $req_interval = CarbonPeriod::create($req_date_from, $req_date_to);
                $req_array = [];
                foreach($req_interval as $date)                 
                    $req_array[] = $date->format('Y-m-d'); 

                $sign_in_out = Sign_in_out::where('emp_id',$suspension->user_id)->whereIn('date', $req_array)->pluck('date')->toArray();
                $diff = array_diff($req_array,$sign_in_out);

                foreach ($diff as $date)
                // while (strtotime($date) <= strtotime($end))
                {   
                    $holiday = Helpers::isThisDate($date,"","Holiday",$suspension->user_id);
                    $weekend = Helpers::isThisDate($date,"","Weekend",$suspension->user_id);
                    $leave = Helpers::isThisDate($date,"Accepted","Leave",$suspension->user_id);
                    $first_half_day = Helpers::isThisDate($date,"Accepted","Half Day",$suspension->user_id,"First");
                    $second_half_day = Helpers::isThisDate($date,"Accepted","Half Day",$suspension->user_id,"Second");
                    $suspend = Helpers::isThisDate($date,"","Suspend",$suspension->user_id);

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
                        $status = "Absent";
                        Helpers::penalise($suspension->user_id,$date,"absent",$profile);
                    }

                    $sign_in_out = new Sign_in_out();
                    $sign_in_out->emp_id = $suspension->user_id;
                    $sign_in_out->status = $status;
                    $sign_in_out->date = $date;
                    $sign_in_out->attended = 0;
                    if(!$sign_in_out->save())
                    {
                        $result = [];
                        $result['status'] = 'error';
                        $result['page'] = 'none';
                        $result['msg'] = "There was an error".$date;
                        return response()->json($result);  
                    }
                    // $date = date ("Y-m-d", strtotime("+1 day", strtotime($date)));
                }
                
            }
        }

        $result = [];
        $result['status'] = 'success';
        return response()->json($result);  
    }

    public function delete($id)
    {
        $suspension = Suspend::find($id);
        
        //set timezone to office of employee
        $employee = User::where('id',$suspension->user_id);
        $emp_office = $employee->value('office_id');
        $emp_start_at = $employee->value('starts_at');
        $emp_time_zone = Office::where('id',$emp_office)->value('time_zone');
        date_default_timezone_set($emp_time_zone);

        if($delete = Suspend::find($id)->delete())
        {
            if(
                ((strtotime($suspension->start_date) < strtotime(date("Y-m-d"))) && empty($suspension->end_date))
                ||
                (strtotime($suspension->start_date) <= strtotime(date("Y-m-d")) && strtotime($suspension->end_date) >= strtotime(date("Y-m-d")))
            )

            {
                $active_employee = User::find($suspension->user_id);
                $active_employee->active = 1;
                $active_employee->save();
            } 
        }
    }
}