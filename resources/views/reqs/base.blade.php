<?php 
	$i ="inbound_rquests" ; $j = $type;
	
	if($type == "All"){
		
	$i ="user_requests";
	$j = $status;
	if($taken ==1){
		$j=3;
	}
	}
	
	if($type == "Overtime_report"){
		$i = 	"Overtime_report";
	}
 ?>
@extends('admin.master')
@section('plugins_css')
<style>
.swal2-modal .swal2-title {
	line-height: 45px;
}
</style>
@stop

@section('plugins_js')

@stop

@section('page_js')
<script type="text/javascript" src="{{asset('assets/admin/pages/scripts/user_requests.js')}}"></script>
@endSection

@section('add_inits')

@stop

@section('title')
Requests
@stop

@section('page_title')
Requests
@stop

@section('page_title_small')

@stop

@section('content')
@include($partialView)
@stop

