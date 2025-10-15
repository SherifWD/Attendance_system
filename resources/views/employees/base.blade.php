<?php
	$i ="employees" ; $j = "";
?>
@extends('admin.master')
@section('plugins_css')
<style>
	.select_div{
		    float: right;
		    padding-right: 200px;
		    margin-right: 650px;
	}
	.select_menu{
		font-size: 14px;
	    font-weight: 400;
	    border-radius: 5px !important;
	}
	.select_menu > a:after {
    border-color: #FF0000 rgba(0, 0, 0, 0) rgba(0, 0, 0, 0);
	}
</style>
@stop
@section('plugins_js')
@stop
@section('page_js')
<script type="text/javascript" src="{{asset('assets/admin/pages/scripts/employees.js')}}"></script>
@endSection
@section('add_inits')
@stop
@section('title')
Employees
@stop
@section('page_title')
@if($partialView == 'employees.profile')
{{$employee->name}}'s profile for year
<div class="col-md-3 select_div">
<select name="year" data-validation="required" data-name="year" class="form-control select_menu">
	@foreach($employee_working_years as $year)
	<option value="{{$year}}">{{$year}}</option>
	@endforeach
</select>
</div>
@else
Employees
@endif
@stop
@section('page_title_small')
@stop
@section('content')
@include($partialView)
@stop