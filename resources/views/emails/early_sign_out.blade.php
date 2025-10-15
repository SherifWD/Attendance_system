@extends('emails.master')
@section('content')
<h3>{{$sign_in_out->getEmployee->name}} Signed Out Early {{ Carbon\Carbon::parse($sign_in_out->date)->format('l d, M Y') }} And His Sign Out Time Was {{ $sign_in_out->sign_out_time }}</h3>




@stop