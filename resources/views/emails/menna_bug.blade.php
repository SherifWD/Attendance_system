@extends('emails.master')
@section('content')

	<h3> {{Auth::user()->name}} {{Auth::user()->email}} problem </h3>

	<h3>
		@if(isset($bugs_data['dateTime']))
			dateTime : {{$bugs_data['dateTime']}}
		@endif
	</h3>
	
	<h3>
		@if(isset($bugs_data['now']))
			now : {{$bugs_data['now']}}
		@endif
	</h3>
	
	<h3>
		@if(isset($bugs_data['forceConfirm']))
			forceConfirm : {{$bugs_data['forceConfirm']}}
		@endif
	</h3>

	<h3>
		@if(isset($bugs_data['end_of_day_dateTime']))
			end_of_day_dateTime : {{$bugs_data['end_of_day_dateTime']}}
		@endif
	</h3>

	<h3>
		@if(isset($bugs_data['user_id']))
			user_id : {{$bugs_data['user_id']}}
		@endif
	</h3>

	<h3>
		
		@if(isset($bugs_data['sign_in_by']))
			sign_in_by :{{$bugs_data['sign_in_by']}}
		@endif
	</h3>

	<h3>
		@if(isset($bugs_data['sign_out_time']))
			sign_out_time : {{$bugs_data['sign_out_time']}}
		@endif
	</h3>

	<h3>
		@if(isset($bugs_data['sign_in_id']))
			sign_in_id : {{$bugs_data['sign_in_id']}}
		@endif
	</h3>

	<h3>
		
		@if(isset($bugs_data['sign_in_id_record']))
			sign_in_id_record : {{$bugs_data['sign_in_id_record']}}
		@endif
	</h3>

	<h3>
		@if(isset($bugs_data['sign_in_id_get']))
			sign_in_id_get : {{$bugs_data['sign_in_id_get']}}
		@endif
	</h3>

@stop