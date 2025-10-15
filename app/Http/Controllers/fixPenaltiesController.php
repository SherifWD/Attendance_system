<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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

class fixPenaltiesController extends Controller
{

	public  function fixPenalties()
    {
        $penalties = Penalty::where('sign_in_id', '0')->where('date', '>', '2019-01-01 00:00:00')->get();

        $array = array();
        foreach($penalties as $penalty){

            $penalty->sign_in_id = Sign_in_out::where('date', date("Y-m-d",strtotime($penalty->date)))->where('emp_id', $penalty->emp_id)->first()->id;
            array_push($array,$penalty->sign_in_id,$penalty->id);
            $penalty->save();
        }
		            
        return response()->json($array);
    }
}
