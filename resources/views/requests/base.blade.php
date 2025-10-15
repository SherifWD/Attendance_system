<?php 
	$i ="attendance_actions" ; $j = $type;
 ?>
@extends('admin.master')
@section('plugins_css')
@stop

@section('plugins_js')

@stop

@section('page_js')
<script type="text/javascript">


   function conflictRequestsOnRequestingEmergencyLeave(data)
   {
        swal({
        title: '',
        text: data[0],
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes!',
        cancelButtonText: 'No, cancel!',
        confirmButtonClass: 'btn btn-danger',
        cancelButtonClass: 'btn btn-info',
        buttonsStyling: false
    }).then(function () {
        $.ajax({
            url: '/admin/requests/deleteConflictRequests',
            method: 'post',
            data: {ids:data[1]},
            success: function (data) {
                swal(
                    'Deleted!',
                    'Done.',
                    'success'
                )
            },
            error: function (data) {
                swal(
                    'Sorry!',
                    'There was an error',
                    'error'
                )
            }
        });

    })
   } 

   function conflictRequestsOnRequesting(msg)
   {
        swal({
        title: '',
        text: msg,
        type: 'warning',
    })
   } 

</script>
@endSection
@section('layout_js')
<script type="text/javascript">

$(".timepicker-no-seconds").timepicker({
                autoclose: !0,
                minuteStep: "<?php echo Auth::user()->getProfile->min_permission_unit;?>",
            })
			$('.timepicker-no-seconds').keypress(function(event) {
       event.preventDefault();
       return false;
   });
</script>
@endSection
@section('add_inits')

@stop

@section('title')
Attendance Actions
@stop

@section('page_title')
Attendance Actions
@stop

@section('page_title_small')

@stop

@section('content')
@include($partialView)
@stop

