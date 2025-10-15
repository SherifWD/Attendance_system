<?php 
	$i ="user_reports" ; $j = $type;
	
 ?>
@extends('admin.master')
@section('plugins_css')
@stop

@section('plugins_js')

@stop

@section('page_js')
<script type="text/javascript" src="{{asset('assets/admin/pages/scripts/user_reports.js')}}"></script>
@endSection

@section('add_inits')

@stop

@section('title')
Reports
@stop

@section('page_title')
Reports
@stop

@section('page_title_small')

@stop

@section('content')
@include($partialView)
@stop

