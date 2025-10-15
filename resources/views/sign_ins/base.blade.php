<?php 
	$i =$type ; $j = "";
 ?>
@extends('admin.master')
@section('plugins_css')
<link href="https://www.cssscript.com/wp-includes/css/sticky.css" rel="stylesheet" type="text/css">


  <style type="text/css">
  h1 { margin: 150px auto 30px auto; text-align: center; }
    #map {
      width: 100%;
      height: 480px;
    }
  </style>
@stop

@section('plugins_js')

@stop



 


@section('page_js')
 <script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCqoIqVUkh7cGtexhbsGiYosWJtUdGQI5A&language=en"></script>
  <script src="https://unpkg.com/location-picker/dist/location-picker.min.js"></script>
<script type="text/javascript" src="{{asset('assets/admin/pages/scripts/sign_ins.js')}}"></script>


@endSection

@section('add_inits')

@stop

@section('title')
sign_ins
@stop

@section('page_title')
sign_ins
@stop

@section('page_title_small')

@stop

@section('content')
@include($partialView)
@stop

