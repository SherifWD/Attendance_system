<?php

namespace App;
use DB;
use App\Sign_in_out;
use App\Managers_employee;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Company;
use App\Http\Requests;
use Auth;
use App\Http\Helpers\Helpers ; 
use Laravel\Passport\HasApiTokens;
use App\Token  ; 
use App\EmployeeWorkdayLocation ; 
use App\UserNotification ; 

class User extends Authenticatable
{
    use HasApiTokens ; 
    use Notifiable;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    public function getCompany(){
        
        return $this->belongsTo('App\Company', 'company_id', 'id');

    }
    public function getProfile(){
        
        return $this->belongsTo('App\Att_profile', 'att_profile_id', 'id');

    }
    public function getWorkHolidayProfile(){
        
        return $this->belongsTo('App\Att_profile', 'work_on_holiday_profile_id', 'id');

    }
    public function getFirstHalfProfile(){
        
        return $this->belongsTo('App\Att_profile', 'first_half_day_profile_id', 'id');

    }
    public function getSecondHalfProfile(){
        
        return $this->belongsTo('App\Att_profile', 'second_half_day_profile_id', 'id');

    }
    

    public function getOffice(){
        
        return $this->belongsTo('App\Office', 'office_id', 'id');

    }
    public function getRole(){
        
        return $this->belongsTo('App\Employee_role', 'role_id', 'id');

    }
    public function getPosition(){
        
        return $this->belongsTo('App\Position', 'position_id', 'id');

    }
    public function getDepartment(){
        
        return $this->belongsTo('App\Department', 'department_id', 'id');

    }
    public function getManager(){
        
        return $this->belongsTo('App\User', 'manager_id', 'id');

    }

    public function getCopiedManagers(){
        return $this->belongsToMany('App\User', 'managers_employees','employee_id','manager_id');    
    }

    public function getNotificationsSettings(){
        return $this ->hasOne(UserNotification::class, 'emp_id') ;
    }

    public function getTokens(){
        return $this ->hasMany(Token::class, 'emp_id') ; 
    }

    public function getLocations(){
        return $this ->belongsToMany(EmployeeWorkdayLocation::class, 'employee_workday_locations', 'emp_id', 'emp_id')  ;
    }
    
    public function getEmployeesNoSignOutCount()
    {
        $get_employees_of_manager = Managers_employee::where('manager_id',$this->id)->pluck('employee_id')->toArray();

                if($this->role_id == 2  ){
        $sign_ins = DB::table('sign_in')
            ->join('users', 'users.id', '=', 'sign_in.emp_id')
            ->where('users.office_id',$this->office_id)
            ->whereNull('sign_in.sign_out_time')
            ->whereNotNull('sign_in.sign_in_time')
            ->count();
        }
        // Business Partner
        elseif ($this->role_id == 1) {
            $sign_ins = DB::table('sign_in')
            ->join('users', 'users.id', '=', 'sign_in.emp_id')
            ->where('users.company_id',$this->company_id)
            ->whereNull('sign_in.sign_out_time')
            ->whereNotNull('sign_in.sign_in_time')
            ->count();
        }
        // Manager
        else{

$sign_ins = DB::table('sign_in')
            ->join('users', 'users.id', '=', 'sign_in.emp_id')
            ->where(function ($query) use ($get_employees_of_manager) {
                $query->whereIn('sign_in.emp_id',$get_employees_of_manager)
                      ->orWhere('users.manager_id',$this->id);
            })->where(function ($query) use ($get_employees_of_manager) {
                $query->whereNull('sign_in.sign_out_time')
                    ->whereNotNull('sign_in.sign_in_time');
        })
            ->count();
    }
    return $sign_ins;

    

   
    }

    public function getAuthTypeEmployeeNoSignout()
    {
        date_default_timezone_set(Auth::user()->getOffice->time_zone);
        $no_sign_outs = DB::table('sign_in')->where('emp_id',Auth::user()->id)->whereNull('sign_out_time')
            ->whereNotNull('sign_in_time')->whereDate('date','!=',date("Y-m-d"))->get();
            return $no_sign_outs;
    }

    public function getEmployeesPendingRequestCount()
    {
        $get_employees_of_manager = Managers_employee::where('manager_id',$this->id)->pluck('employee_id')->toArray();
        $reqs = DB::table('requests')
        ->join('users', 'users.id', '=', 'requests.emp_id')       
        ->where(function ($query) use ($get_employees_of_manager) {
            $query->whereIn('requests.emp_id',$get_employees_of_manager)
                  ->orWhere('users.manager_id',$this->id);
        })->where(function ($query) use ($get_employees_of_manager) {
            $query->where('requests.status',2);
                  // ->where('requests.type',$type);
        })
            // ->select('requests.*','users.name')
        ->count();
        return $reqs;
    }

    public static function getUserDataDetails ($id){

        $user = self::find($id) ; 
        $data ['id'] = $user ->id  ;
        $data['name'] = $user->name ; 
        $data ['phone'] = empty($user ->phone ) ? '' : $user ->phone  ; 
        $data['company'] = $user->getCompany->name ; 
        $data['role'] = $user->getRole->name ; 
        $data ['img_profile'] = empty($user ->img_path) ? '' : $_SERVER['HTTP_HOST'].'/uploads/'. $user ->img_path  ;
        
        if ($data ['role'] != 'Admin' && $data ['role'] != 'Owner' ){

            if($data ['role'] == 'HR'){
                $data['offices'] = Office::where('id', $user ->getOffice ->id)->where('admin_show', 1)->with(array('departments'=>function($query){
                $query->select('id','name', 'office_id');
            })) ->get(['id', 'name', 'time_zone'])  ;  
            }
            else{
                $office ['id'] = $user ->getOffice ->id; 
                $office ['name'] = $user ->getOffice ->name; 
                $office ['time_zone'] = $user ->getOffice ->time_zone; 

                $data['offices'] = array($office)  ;     
            }
            
            $data ['department'] = $user ->getDepartment ->name  ; 
            $data['position'] =  $user->getPosition->name  ;  
            $data['manager'] =  $user->getManager->name ; 
            $data ['working_status'] = $user ->getWorkingStatus() ;
            $data ['total_normal_leave_quanitiy']=Penalty::where('emp_id',$id)->where('deducted_from','Normal Leaves')->whereYear('date','=',date('Y'))
            ->sum('quantity');
            $data ['total_salary_quanitiy']=Penalty::where('emp_id',$id)->where('deducted_from','Salary')
            ->whereYear('date','=',date('Y'))->sum('quantity');                                            
            $data ['remaining_normal_leaves'] = Helpers::getRemainingLeaves($id,date("Y"),"Normal");
            $data ['remaining_emergency_leaves'] = Helpers::getRemainingLeaves($id,date("Y"),"Emergency");
            $data ['remaining_permissions'] = Helpers::getRemainingPermissions($id,date("Y-m-d"),"month")/60;
         

            $data ['sign_in_required'] = $user ->getProfile ->sign_in_req ; 
            $data ['sign_in_time'] = null ; 
            $data ['sign_out_time'] = null ; 
            $data ['from_home'] = null ; 
             $data ['can_work_home'] = empty($user ->can_work_home) ? 0 : $user ->can_work_home ; 
        $data ['flexible_home'] = empty($user ->flexible_home) ? 0 : $user ->flexible_home ; 
        $data ['can_ex_days'] = empty($user ->can_ex_days) ? 0 : $user ->can_ex_days ;  
        $data ['home_days'] = empty($user ->home_days) ? 0 : explode(',', $user ->home_days) ;  
            $dayLimits = Helpers::getDayLimits("now",$user->id, $user ->getProfile ->profile_type);
            $date = date("Y-m-d",strtotime($dayLimits['start_of_day']));
            $check_signed_in = Sign_in_out::where('date',$date)->where('emp_id',$user->id)->orderBy('sign_in_time','desc')->first() ; 
            
            if($check_signed_in){
                $data ['sign_in_time']  = $check_signed_in ->sign_in_time ; 
                $data ['sign_out_time'] = $check_signed_in ->sign_out_time ; 
                $data ['from_home'] = $check_signed_in ->from_home ; 

            } 
            

        } 

        if($data ['role'] == 'Owner') {
            $data ['position'] = ($user ->getPosition) ? $user ->getPosition ->name : 0 ; 
            $data ['offices'] = Office::where('company_id', $user ->getCompany ->id)->where('admin_show', 1)->with(array('departments'=>function($query){
                $query->select('id','name', 'office_id');
            })) ->get(['id', 'name', 'time_zone']) ; 

        
        }


        
        


        
        

        // $data ['penalties'] = Penalty::where('emp_id',$id)->whereYear('date','=',date('Y'))->orderBy('date', 'desc')->get();

        // $data ['working_status'] = $user ->getWorkingStatus() ; 
        /*
        $data['total_normal_leave_quanitiy']=$total_normal_leave_quanitiy;
        $data['total_salary_quanitiy']=$total_salary_quanitiy;
        */
        return $data ; 
    }
        public function getWorkingStatus()
    {
        $dayLimits = Helpers::getDayLimits("now",$this->id, $this ->getProfile ->profile_type);
        $sign_in_req = $this ->getProfile ->sign_in_req ; 

        if(!$sign_in_req)
        {
            if(!Helpers::isThisDate($dayLimits['start_of_day'], '', 'Holiday', $this->id) && 
            !Helpers::isThisDate($dayLimits['start_of_day'], 'Accepted', 'Leave', $this->id) &&
            !Helpers::isThisDate($dayLimits['start_of_day'], '', 'Weekend', $this->id) )   
                return 'Present' ; 

            return 'Absent' ; 
        }
     

        $date = date("Y-m-d",strtotime($dayLimits['start_of_day']));
        $check_signed_in = Sign_in_out::where('date',$date)->where('emp_id',$this->id)->whereNotNull('sign_in_time')->first();

        if($check_signed_in){

            if($check_signed_in ->status != 'Ontime')
                return 'Late' ;

            return 'Present' ; 
        }
        
        if(Helpers::isThisDate($dayLimits ['start_of_day'], 'Accepted', 'Leave', $this->id))
            return 'Leave';

        else 
            return "Absent" ;


    }


    public function userSignInOutHistory($month, $year){

        return Sign_in_out::where('emp_id',$this->id)
        ->whereMonth ('date', '=', $month)
        ->whereYear ('date', '=', $year)
        ->orderBy('date', 'desc') ; 
        // ->whereMonth('sign_in_time', $month)
        // ->whereYear('sign_in_time', $year);
    }


    public function getRequests()
    {
        return  DB::table('requests')
        ->join('users', 'users.id', '=', 'requests.emp_id')
        ->where('users.id',$this->id);
    
    }

    public function getPenalties($month, $year)
    {

        //if $month = 0 return all penalties for this year 

        return Penalty::where('emp_id',$this ->id)
        ->whereYear('date','=',$year) 
        ->whereMonth('date', ($month == 0) ? '!=' : '=' , $month)
        ->orderBy('date', 'desc');
        
    }

    public function hasRole($roles)
    {
        return in_array($this->getRole->name, $roles); 
    }


     public function getInboundRequests()
    {

        $user_id = $this->id;

        // get employees that the logged user is a copy manager for them
        $get_employees_of_manager = Managers_employee::where('manager_id',$user_id)->get();
        $get_employees_of_manager_array = array();
        
        foreach($get_employees_of_manager as $employee)
        {
            array_push($get_employees_of_manager_array, $employee->employee_id);
        }

        $reqs = DB::table('requests')
        ->join('users', 'users.id', '=', 'requests.emp_id')
        ->where(function ($query) use ($get_employees_of_manager_array,$user_id) {
            $query->whereIn('requests.emp_id',$get_employees_of_manager_array)
                  ->orWhere('users.manager_id',$user_id);
        })->where(function ($query) use ($get_employees_of_manager_array,$user_id) {
            // $query->where('requests.status',2) ;
        }) ; 

        return $reqs ; 


/*
        //Manager
        if ($this ->getRole ->name == 'Manager') {

        $id = $this ->id ; 
            
        $get_employees_of_manager = Managers_employee::where('manager_id',$id)->get();
        $get_employees_of_manager_array = array();
        
        foreach($get_employees_of_manager as $employee)
        {
            array_push($get_employees_of_manager_array, $employee->employee_id);
        }


        $reqs = DB::table('requests')
        ->join('users', 'users.id', '=', 'requests.emp_id')
        ->where(function ($query) use ($get_employees_of_manager_array,$id) {
            $query->whereIn('requests.emp_id',$get_employees_of_manager_array)
            ->orWhere('users.manager_id',$id);
        })->where(function ($query) use ($get_employees_of_manager_array,$id) {
            // $query->whereIn('requests.status',array(0,1));
        });

        return $reqs ; 
        

        //HR

        } else if($this ->getRole ->name == 'HR'){
        
        $reqs = DB::table('requests')
        ->join('users', 'users.id', '=', 'requests.emp_id')
        ->where('users.office_id', $this ->office_id)
        ->where(function ($query)  {
            // $query->whereIn('requests.status',array(0,1));
        });

        return $reqs ; 
        }
        
*/

    }



    public static function getChildrenPenalties($id, $month, $year){



         $user = User::find($id) ; 

         if($user ->getRole ->name == 'Manager'){


        $get_employees_of_manager = Managers_employee::where('manager_id',$id)->get();

        $get_employees_of_manager_array = array();
        foreach($get_employees_of_manager as $employee){
            array_push($get_employees_of_manager_array, $employee->employee_id);
        }

        $user_id = $id ; 

        //if month = 0 return all the penalties for this year 
        
             return DB::table('penalties')
             ->whereYear('penalties.date', '=', $year)
            ->whereMonth('penalties.date', ($month == 0) ? '!=' : '=', $month)
            ->join('users', 'users.id', '=', 'penalties.emp_id')
            ->where(function ($query) use ($get_employees_of_manager_array,$user_id) {
                $query->whereIn('penalties.emp_id',$get_employees_of_manager_array)
                ->orWhere('users.manager_id',$user_id);
            }) ; 


    }

    if($user ->getRole ->name = "Owner"){

        return DB::table('penalties')
            ->join('users', 'users.id', '=', 'penalties.emp_id')
            ->whereYear('penalties.date', '=', $year)
            ->whereMonth('penalties.date', ($month == 0) ? '!=' : '=', $month)
            ->where('users.company_id',$user->company_id)
             ; 


    }


    //if month =0  return all the penalties for this year
       
        return DB::table('penalties')
            ->join('users', 'users.id', '=', 'penalties.emp_id')
            ->whereYear('penalties.date', '=', $year)
            ->whereMonth('penalties.date', ($month == 0) ? '!=' : '=', $month)
            ->where('users.office_id',$user->office_id)
             ; 

    }


    public function showSignInButton()
    {    
        if(!$this->active)
            return false;

        if(!$this->getProfile->sign_in_req)
            return false;

        //if employee changed to require sign in from today
        //apply sign_in from tomorrow
        if($this->getProfile->sign_in_req)
        {
            // get the last started date
            date_default_timezone_set($this->getOffice->time_zone);
            $now = date("Y-m-d H:i:s");
            $last_started_day = Helpers::moveUntill($now,"24:00:00",$this->getProfile->sign_in_start_time,"Backward");
            $dayLimits = Helpers::getDayLimits($last_started_day,$this->id,"normal");
            $last_started_day = date("Y-m-d",strtotime($dayLimits['start_of_day']));

            $req_sign_day = Sign_in_out::whereNull('sign_in_time')->where('date', $last_started_day)->where('emp_id',$this->id)->first();

            if($req_sign_day)
            return false;
        }

        return true;
    }

}
