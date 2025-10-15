<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Helpers\Helpers;
use Illuminate\Support\Facades\Route;

use App\Http\Requests;
use Auth;
use App\Position;
use App\User;
use App\Department;
use App\Employee_role;
use App\Att_profile;
use App\Office;
use App\Company;
use Hash;
use App\Managers_employee;
use App\Penalty;
use App\Suspend;
use App\Location;
use App\EmployeeWorkdayLocation;
use App\Sign_in_out;
use Carbon\Carbon;


class employeeController extends Controller
{
	public function __construct(){
        
            $this->logged_user = auth() ->user();
            

	}
    public function index() {
        // Non business partner
        if($this->logged_user->office_id !=0){
            $employees = User::where('admin_show',1)->where('company_id',$this->logged_user->company_id)->where('office_id',$this->logged_user->office_id)->get();

            if($this->logged_user->role_id == 3){

                $employees_copied_manager=Managers_employee::where("manager_id",$this->logged_user->id)->pluck("employee_id");

                // dd($employees_copied_manager);

                $employees = User::where('admin_show',1)->where('company_id',$this->logged_user->company_id)->where('office_id',$this->logged_user->office_id)
                     ->whereIn('id',$employees_copied_manager)->orWhere('manager_id',$this->logged_user->id)->get();
            }
        }
        // business partner
        else{
            $employees = User::where('admin_show',1)->where('company_id',$this->logged_user->company_id)->get();
        }
        $data = [];
        $data['partialView'] = 'employees.list';
        $data['employees'] = $employees; 
        return view('employees.base', $data);
    }

    public function init(){
    	$employee = new User();
    	$employee->save();
    	return redirect('/admin/employees/'.$employee->id.'/edit');
    }

    public function edit($id){
    	$employee =  User::find($id);
    	$employee->save();
    	$offices = Office::where('admin_show',1)->where('company_id',$this->logged_user->company_id)->orderBy('name')->get();
    	$entriess = Managers_employee::where('employee_id',$employee->id)->get();

        $locations = null;
        if($employee->getOffice)
            $locations = Location::where('office_id', $employee ->getOffice ->id) ->whereNull('is_office') ->where('admin_show', '1') ->get() ; 
        $employee_workdays_locations = EmployeeWorkdayLocation::where('emp_id', $employee ->id) ->get(['location_id', 'workday'])  ->toArray() ;
        \Log::info($employee_workdays_locations)  ;
        
        $weekdays = array('Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday') ; 
        $workdays = array(); 
        $weekends = array(); 
        if($employee->getProfile){
            $weekends = $employee->getProfile->weekends; 
            $weekends = explode(',', $weekends); 
        }

        foreach ($weekdays as $weekday) {
            if(!in_array($weekday, $weekends))
                array_push($workdays, $weekday) ; 
        }
        $entries = [];
        foreach($entriess as $entry){
        	array_push($entries, $entry->manager_id);
        }
    	if($this->logged_user->office_id !=0){
    		$positions = Position::where('admin_show',1)->where('company_id',$this->logged_user->company_id)->where('office_id',$this->logged_user->office_id)->orderBy('name')->get();
    		$departments = Department::where('admin_show',1)->where('company_id',$this->logged_user->company_id)->where('office_id',$this->logged_user->office_id)->orderBy('name')->get();
    		$profiles = Att_profile::where('admin_show',1)->where('company_id',$this->logged_user->company_id)->where('office_id',$this->logged_user->office_id)->orderBy('name')->get();
    		$managers = User::where('admin_show',1)->where('id','!=',$employee->id)->whereIn('role_id',array(1, 2, 3))->where('company_id',$this->logged_user->company_id)->where('office_id',$this->logged_user->office_id)->orWhere('role_id',1)->orderBy('name')->get();
    	}else{
    		$positions = Position::where('admin_show',1)->where('company_id',$this->logged_user->company_id)->orderBy('name')->get();
    		$departments = Department::where('admin_show',1)->where('company_id',$this->logged_user->company_id)->orderBy('name')->get();
    		$profiles = Att_profile::where('admin_show',1)->where('company_id',$this->logged_user->company_id)->orderBy('name')->get();
    		$managers = User::where('admin_show',1)->where('id','!=',$employee->id)->whereIn('role_id',array(1, 2, 3))->where('company_id',$this->logged_user->company_id)->orderBy('name')->get();
    	}
    	$roles = Employee_role::where('admin_show',1)->where('id','>',$this->logged_user->role_id)->get();
        $data = [];
        $data['entries'] = $entries;
        $data['offices'] = $offices;
        $data['positions'] = $positions;
        $data['departments'] = $departments;
        $data['profiles'] = $profiles;
        $data['managers'] = $managers;
        $data['employee'] = $employee;
        $data['roles'] = $roles;
        $data ['workdays'] = $workdays ; 
        $data ['locations'] = $locations ; 
        $data ['employee_workdays_locations'] = $employee_workdays_locations ; 
        $data['partialView'] = 'employees.form';
        return view('employees.base', $data);
    }
    public function profile($id){

        $employee =  User::find($id);
        $employee_working_years = [];
        date_default_timezone_set($employee->getOffice->time_zone);
        $employee_starting_year = date("Y-m-d", strtotime($employee->starts_at));
        array_push($employee_working_years, date("Y",strtotime($employee_starting_year)));
        while ( $employee_starting_year<date("Y")) {
            $employee_starting_year = date("Y-m-d", strtotime($employee_starting_year. " + 1 year"));
           array_push($employee_working_years,date('Y',strtotime($employee_starting_year)));
        }
        $penalties = Penalty::where('emp_id',$id)->whereYear('date','=',date('Y'))->orderBy('date', 'desc')->get();
        $total_normal_leave_quanitiy=Penalty::where('emp_id',$id)->where('deducted_from','Normal Leaves')->whereYear('date','=',date('Y'))
                                            ->sum('quantity');
        $total_salary_quanitiy=Penalty::where('emp_id',$id)->where('deducted_from','Salary')
                                       ->whereYear('date','=',date('Y'))->sum('quantity');                                            
        $remaining_normal_leaves = Helpers::getRemainingLeaves($id,date("Y"),"Normal");
        $remaining_emergency_leaves = Helpers::getRemainingLeaves($id,date("Y"),"Emergency");
        $remaining_permissions = Helpers::getRemainingPermissions($id,date("Y-m-d H:i:s"),"month");
        $data = [];
        rsort($employee_working_years);
        $data['employee_working_years'] = $employee_working_years;
        $data['penalties'] = $penalties;
        $data['remaining_normal_leaves'] = $remaining_normal_leaves;
        $data['remaining_emergency_leaves'] = $remaining_emergency_leaves;
        $data['remaining_permissions'] = $remaining_permissions/60;
        $data['employee'] = $employee;
        $data['partialView'] = 'employees.profile';
        //////////////////////Updating/////////////////
        $data['total_normal_leave_quanitiy']=$total_normal_leave_quanitiy;
        $data['total_salary_quanitiy']=$total_salary_quanitiy;
        /////////////end updating////////////////////
        return view('employees.base', $data);
    }
    // ajax request on change year
    public function getEmployeeRemainingNormalAndEmergencyLeaves(Request $request)
    {
        $data = $request->input();
        $return_data=[];
        $return_data['remaining_normal_leaves'] = Helpers::getRemainingLeaves($data['id'],$data['year'],"Normal");
        $return_data['remaining_emergency_leaves'] = Helpers::getRemainingLeaves($data['id'],$data['year'],"Emergency");
        $return_data['penalties'] = Penalty::where('emp_id',$data['id'])->whereYear('date','=',$data['year'])->get();
        foreach($return_data['penalties'] as $penalty)
        {
            $penalty->date = Carbon::parse($penalty->date)->format('l d, M Y');
        }
        $return_data['total_normal_leave_quanitiy']=Penalty::where('emp_id',$data['id'])->where('deducted_from','Normal Leaves')->whereYear('date','=',$data['year'])
                                            ->sum('quantity');
        $return_data['total_salary_quanitiy']=Penalty::where('emp_id',$data['id'])->where('deducted_from','Salary')
                                       ->whereYear('date','=',$data['year'])->sum('quantity');
        return  $return_data;
    }

    public function save(Request $request){
        $data = $request->input();
        //Validations
        $check_email = User::where('email',$data['email'])->where('id','!=',$data['id'])->count();
        if($check_email !=0){
            $data = [];
            $data['status'] = 'error';
            
            $data['msg'] = "Email already exists";
            return response()->json(
                        $data
            );
        }
        // Work from home number of days validation
        if(isset($data['home_days'])){
            $number_of_home_days = count($data['home_days']);
            $max_per_week = $data['max_homeDays_per_week'];

            if($number_of_home_days>$max_per_week){
               $data = [];
                $data['status'] = 'error';
                
                $data['msg'] = "Number of default work days chosen can not exceed maximum number of work from home days per week";
                return response()->json(
                            $data
                ); 
            }
        }
        // Strats at validation
        $starts_at = date("Y-m-d",strtotime($data['starts_at']));
        $office = Office::find($data['office_id']);
        $employee = User::find($data['id']);
        date_default_timezone_set($office->time_zone);
        $now = date("Y-m-d");
        if($employee->user_created_at){
            $created_at = $employee->user_created_at;
        }else{
            $created_at = $now;
        }
        
        if(strtotime($starts_at) < strtotime($created_at)){
            $data = [];
            $data['status'] = 'error';
            
            $data['msg'] = "The date chosen as the start date for considering this employee absent is invalid";
            return response()->json(
                        $data
            );

        }

        $employee = User::find($data['id']);
        $employee->office_id = $data['office_id'];
        $employee->company_id = $data['company_id'];
        $employee->name = $data['name'];
        $employee->email = $data['email'];
        $employee->phone = $data['phone'];
        $employee->department_id = $data['department_id'];
        $employee->manager_id = $data['manager_id'];
        $employee->position_id = $data['position_id'];
        $employee->att_profile_id = $data['att_profile_id'];
        $employee->starts_at = $starts_at;
        $employee->user_created_at = $created_at;
        //$employee->user_type = $data['user_type'];
        $employee->admin_show = 1;
        $employee->role_id = $data['role_id'];
        $employee->password = Hash::make($data['password']);
        $employee->dec_password = $data['password'];
        $employee->can_work_home = $data['can_work_home'];
        $employee->max_homeDays_per_week = $data['max_homeDays_per_week'];
        $employee->flexible_home = $data['flexible_home'];
        $employee->can_ex_days = $data['can_ex_days'];
        if(isset($data['home_days'])){
            $data['home_days'] = implode (",", $data['home_days']);
        }else{
            $data['home_days'] = ""    ;
        }
        $employee->home_days =  $data['home_days'];

        $existing_entries = array();
        if(isset($data['copied_managers'])){
	        
	        foreach($data['copied_managers'] as $manager){
	        	$entry = Managers_employee::where('manager_id',$manager)->where('employee_id',$employee->id)->first();
	        	if(!$entry){
	        		$entry = new Managers_employee();
	        	}
	        	$entry->manager_id = $manager;
	        	$entry->employee_id = $employee->id;
	        	$entry->save();
	        	array_push($existing_entries, $entry->manager_id);
	        }
	        
	    }
	    $delete_holidays = Managers_employee::whereNotIn('manager_id',$existing_entries)->where('employee_id',$employee->id)->delete();

        $weekdays = array('Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday') ; 
        $workdays = array() ; 
        $weekends = $employee ->getProfile ->weekends ; 
        $weekends = explode(',', $weekends) ; 
        $emp_workdays_locations = array() ;

        foreach ($weekdays as $weekday) {
            if(!in_array($weekday, $weekends))
                array_push($workdays, $weekday) ; 
        }



        foreach($workdays as $workday){

            if(isset($data [$workday]))
            {

                foreach($data [$workday] as  $v){

                    array_push($emp_workdays_locations, ['location_id' => $v, 'workday' => $workday]) ; 

                }

            }

        }


        \Log::debug($employee ->getLocations()->sync($emp_workdays_locations)) ; 
        if($employee->save()){
            $data = [];
            $data['status'] = 'success';
            $data['page'] = '/admin/employees';
            $data['msg'] = "Saved Successfully";
            return response()->json(
                        $data
            );  
        }else{
        	$data = [];
            $data['status'] = 'error';
            $data['page'] = 'none';
            $data['msg'] = "There was an error";
            return response()->json(
                        $data
            );  
        }
    }
    
    public function delete($id){
       $delete = User::find($id)->delete();
    }

    //go to suspension form
    public function suspension($employee_id)
    {
        $data['partialView'] = 'employees.suspension_form';
        $data['emp_id'] = $employee_id;
        return view('employees.base',$data);
    }

    //get date and create suspension
    public function saveSuspension(Request $request)
    {

        $data = $request->input();
        $result = [];

        //set timezone to office of employee
        $emp_office = User::where('id',$data['id'])->value('office_id');
        $emp_time_zone = Office::where('id',$emp_office)->value('time_zone');
        date_default_timezone_set($emp_time_zone);

        //get last sign in of employee
        $last_day_sign_in = Sign_in_out::where('emp_id',$data['id'])
                            ->orderBy('date', 'desc')
                            ->value('date');
                            // dd($last_day_sign_in);

        //create suspension
        $last_suspension_period = Suspend::where('user_id',$data['id'])->where('admin_show', 1)->get();
        foreach ($last_suspension_period as $last) {
             # code...
            //check if requested date is equal start date or end date of last suspensions or it between period of suspension
            if((strtotime($data['start_date']) > strtotime($last['start_date']) && strtotime($data['start_date']) < strtotime($last['end_date'])) || strtotime($data['start_date']) == strtotime($last['start_date']) || strtotime($data['start_date']) == strtotime($last['end_date'])) {

                $result['status'] = 'error';
                $result['msg'] = 'The employee was suspended at this period';
                return $result;

            }

         } 

         //check if requested date is before last sign in date of employee
        if(strtotime($data['start_date']) > strtotime($last_day_sign_in)) {

                $suspened_employee = New Suspend;
                $suspened_employee->user_id = $data['id'];
                $suspened_employee->start_date = date('Y-m-d', strtotime($data['start_date']));
                $suspened_employee->save();

                $result['status'] = 'success';
                $result['page'] = '/admin/employees';
                $result['msg'] = 'Employee has been suspended successfully';

                return $result;
             
        }   

                $result['status'] = 'error';
                $result['msg'] = 'The employee was attended after this day';
                return $result;
    }

    //go to activation form
    public function activation($employee_id)
    {
        $data['partialView'] = 'employees.activation_form';
        $data['emp_id'] = $employee_id;
        return view('employees.base',$data);
    }

    //get date of activation and 

    public function saveActivation(Request $request)
    {
        $data = $request->input();
        $request_end_date = $data['end_date'];
        // Carbon::now()->format('Y-m-d');


        //get the suspend record to update data 
        $suspension = Suspend::where('user_id',$data['id'])
        ->where('admin_show', 1)
        ->where(function($query) use ($request_end_date) {
            $query->where(function($query) use ($request_end_date){
                $query->where('start_date', '<=', date("Y-m-d",strtotime($request_end_date)))
                ->where('end_date', '>', date("Y-m-d",strtotime($request_end_date)));
            })
            ->orWhere(function($query)use ($request_end_date) {
                $query->where('start_date', '<=', date("Y-m-d",strtotime($request_end_date)))
                ->whereNull('end_date');
            });
        })
        ->first();

        if(empty($suspension))
        {
            $result = [];
            $result['status'] = 'error';
            $result['page'] = '/admin/employees';
            $result['msg'] = 'There is no suspension interval starts before the requested date.';
            return $result; 
        }

        $user = User::find($suspension->user_id);

        if(!empty($old_end_date = $suspension->end_date))
        {
            //if the requested date out of suspension interval
            if(!((strtotime($request_end_date) <= strtotime($suspension->end_date)) || (strtotime($request_end_date) >= strtotime($suspension->start_date))))
            {
                $result = [];
                $result['status'] = 'error';
                $result['page'] = '/admin/employees';
                $result['msg'] = 'Please insert date inside the suspention interval';
                return $result;      
            }
        }
        else
        {
            if(strtotime($request_end_date) < strtotime($suspension->start_date))
            {
                $result = [];
                $result['status'] = 'error';
                $result['page'] = '/admin/employees';
                $result['msg'] = 'Please insert date after the suspention interval start date';
                return $result;      
            }
        }

        $suspension->end_date = date ("Y-m-d", strtotime("-1 day", strtotime($request_end_date)));
        $suspension->save();

        // if(!empty($old_end_date))
            // $date = $suspension->end_date;
        // else
            $date = date ("Y-m-d", strtotime("+1 day", strtotime($suspension->end_date)));

        while (strtotime($date) <=  strtotime(date("Y-m-d")))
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
            $date = date ("Y-m-d", strtotime("+1 day", strtotime($date)));
        }
      
        if(strtotime($suspension->end_date) < strtotime(date("Y-m-d")))
        {
            $active_employee = User::find($suspension->user_id);
            $active_employee->active = 1;
            $active_employee->save();
        }

        $result = [];
        $result['status'] = 'success';
        $result['page'] = '/admin/employees';
        $result['msg'] = 'Employee will be activite at requested date';
        return $result;      
    }

}
