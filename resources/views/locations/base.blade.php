<?php 
	$i ="locations" ; $j = "";
 ?>
@extends('admin.master')
@section('plugins_css')
@stop

@section('plugins_js')

@stop

@section('page_js')
<script type="text/javascript" src="{{asset('assets/admin/pages/scripts/locations.js')}}"></script>
@endSection

@section('add_inits')

@stop

@section('title')
Locations
@stop

@section('page_title')
Locations
@stop

@section('page_title_small')

@stop

@section('content')
@include($partialView)
@stop

