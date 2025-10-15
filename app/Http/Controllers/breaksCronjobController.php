<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Helpers\Helpers;
use App\User;
use Auth;
use DateTime;
use DB;
use App\Office;

class breaksCronjobController extends Controller
{

	public function run(){

    	$all_offices = Office::where('admin_show',1)->get();

		foreach($all_offices as $office){
			date_default_timezone_set($office->time_zone);
			$office_employees = User::where('office_id',$office->id)->pluck('id');
			foreach ($office_employees as $key => $office_employee) {
				Helpers::checkBreakSessionEnd($office_employee, date("Y-m-d H:i:s"));
			}
			
		}
		
		return "Everything is OK";
	}
}
