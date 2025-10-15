<?php

namespace App\Http\Controllers;

use App\Http\Helpers\Helpers ; 
use Illuminate\Http\Request;
use App\Break_in_out  ; 
use App\Sign_in_out ; 
use Auth ; 

class breaksController extends Controller
{
    public $logged_user ; 

    public function __construct(){
        if(!Auth::user())
            return route('logout');
        $this->logged_user = Auth::user();
        $this->normal_profile = $this->logged_user->getProfile; 
        date_default_timezone_set($this->logged_user->getOffice->time_zone);
        $this->date = date("Y-m-d");
        $this->dateTime = date("Y-m-d H:i:s");
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $break = Break_in_out::where('emp_id', $this->logged_user->id)->orderBy('break_in_time', 'desc')->first() ; 
        if($break){
            $status = $break->break_out_time ? 'break_in' : 'break_out' ;     
        }
        else 
            $status = 'break_in'; 
        
        return view('breaks.index', compact('status')) ; 
    }


    public function status()
    {
        $break = Break_in_out::where('emp_id', $this->logged_user->id)->orderBy('break_in_time', 'desc')->first() ; 
        if($break){
            $status = $break->break_out_time ? 'break_in' : 'break_out' ;     
        }
        else 
            $status = 'break_in'; 
        
        return response([
            'status' => 'success' ,
            'msg' => $status
        ]);
    }
    
    /**
     */
    public function break_in()
    {   
        

        //some validation 
        $break = Break_in_out::where('emp_id', $this->logged_user->id)->orderBy('break_in_time', 'desc')->first() ; 
        if($break && !$break->break_out_time) 
        {
            $result = [];
            $result['status'] = 'error';
            $result['msg'] = 'you are already in a break';
            return response()->json($result); 
        }

        $no_of_allowed_breaks = $this->logged_user->getProfile->number_of_allowed_break_sessions_per_day; 
        $maximum_break_session_duration = $this->logged_user->getProfile->maximum_break_session_duration; 
        $maximum_break_duration = $this->logged_user->getProfile->maximum_break_duration; 
        
        $today_breaks = Helpers::getEmployeeTodayBreakSession($this->logged_user->id, date("Y-m-d H:i:s"));
        $interval =  $today_breaks['interval'];
        $today_breaks =  count($today_breaks['today_break_sessions']);

        $breaks_taken = 0 ; 
        
        // foreach ($breaks as $break_unit) {

        //     $out =  strtotime($break_unit->break_out_time) ; 
        //     $in = strtotime($break_unit->break_in_time ) ; 

        //     $breaks_taken +=  ceil(($out - $in) / Helpers::timeToSeconds($this->logged_user->getProfile->maximum_break_session_duration)) ; 
        // }

        if($today_breaks == $no_of_allowed_breaks) 
        {
            $result = [];
            $result['status'] = 'error';
            $result['msg'] = "you've exceeded the maximum number of breaks per day";
            return response()->json($result); 
        }

        if($interval && $maximum_break_duration <= $interval) 
        {
            $result = [];
            $result['status'] = 'error';
            $result['msg'] = "you've exceeded the maximum break duration per day";
            return response()->json($result); 
        }
        
        $break  = new Break_in_out; 
        $break->emp_id = $this->logged_user->id; 
        $break->date = date("Y-m-d"); 
        $break->break_in_time = date("Y-m-d H:i:s"); 
        $break->admin_show = 1; 
        $break->save();

        $result = [];
        $result['status'] = 'success';
        return response()->json($result);  
    }

    public function break_out()
    {
        $break = Break_in_out::where('emp_id', $this->logged_user->id)->orderBy('break_in_time', 'desc')->first() ; 
        if(!$break->break_out_time)
            $break->break_out_time = date("Y-m-d H:i:s"); 
        $break->save(); 

        $result = [];
        $result['status'] = 'success';
        return response()->json($result);  
    }

    public function refreshBreakInOut(){

        $buttons = Helpers::breakInOutButtonStatus($this->logged_user->id,$this->dateTime);
        return $buttons;
        
        // $response = array();

        // if(Auth::user()->inBreak()){
        //     $response['show'] = "break_out";
        //     $response['hide'] = "break_in";
        // }else{
        //     $response['show'] = "break_in";
        //     $response['hide'] = "break_out";
        // }
        // return $response;
    }
}
