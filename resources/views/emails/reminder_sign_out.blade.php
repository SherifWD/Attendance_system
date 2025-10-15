@extends('emails.master')
@section('content')
<h3>{{$sign_in_out->getEmployee->name}} Did Not Yet Sign Out On {{ Carbon\Carbon::parse($sign_in_out->date)->format('l d, M Y') }}</h3>
<h3>Please Remember To Sign Out</h3>
@stop