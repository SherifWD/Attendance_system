@extends('emails.master')
@section('content')
<h3>
	{{Auth::user()->name}} {{Auth::user()->email}} problem 
	 
	dateTime : {{$bugs_data['dateTime']}}

    now : {{$bugs_data['now']}}

    emp_id : {{$bugs_data['emp_id']}}

    date : {{$bugs_data['date']}}

    created_date : {{$bugs_data['created_date']}}

    user_id : {{$bugs_data['user_id']}}

    sign_in_time : {{$bugs_data['sign_in_time']}}

    status : {{$bugs_data['status']}}

    early_late : {{$bugs_data['early_late']}}

    early_late_time : {{$bugs_data['early_late_time']}}

    day_type : {{$bugs_data['day_type']}}

    from_home : {{$bugs_data['from_home']}}

    calculated_min_sign_out_time : {{$bugs_data['calculated_min_sign_out_time']}}

	sign_in_id : {$bugs_data['sign_in_id']}}
</h3>
@stop