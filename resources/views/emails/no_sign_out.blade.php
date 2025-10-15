@extends('emails.master')
@section('content')
<h3>{{$sign_in_out->getEmployee->name}} Did Not Sign Out On {{ Carbon\Carbon::parse($sign_in_out->date)->format('l d, M Y') }}</h3>




@stop