<link href="https://www.cssscript.com/wp-includes/css/sticky.css" rel="stylesheet" type="text/css">
  <script type="text/javascript"
          src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCqoIqVUkh7cGtexhbsGiYosWJtUdGQI5A&language=en"></script>
  <script src="https://unpkg.com/location-picker/dist/location-picker.min.js"></script>
  <style type="text/css">
  h1 { margin: 150px auto 30px auto; text-align: center; }
    #map {
      width: 100%;
      height: 480px;
    }
  </style>



<div class="portlet box green">
    <div class="portlet-title">
        <div class="caption">
            <i class="fa fa-gift"></i> New  </div>
        <div class="tools">
            <a href="javascript:;" class="collapse"> </a>
        </div>
    </div>
    <div class="portlet-body form">
        <!-- BEGIN FORM-->
        <form action="{{route('admin.offices.save')}}" method="post" class="ajax_form">
        <div  id="main-form" novalidate method="POST" class="larajsval form"> 
            <div class="form-body">
            <div class="mt-element-ribbon bg-grey-steel">
                                                <div class="ribbon ribbon-border-hor ribbon-clip ribbon-color-primary uppercase">
                                                    <div class="ribbon-sub ribbon-clip"></div> Main Info </div>
                                                <p class="ribbon-content">
                                                <div class="form-group">
                                                  <div class="form-group">
                    <label>Name</label>
                    <input name="name" class="form-control" data-validation="required" data-name="Name" value="{{$office->name}}" >
                    <span class="error_message"></span>
                    <input type="hidden" name="id" id="hiddenField" value="{{$office->id}}" data-validation="" data-name="id" />
                    <input type="hidden" name="company_id" id="company_id" value="{{Auth::user()->getCompany->id}}" data-validation="" data-name="company_id" />
                    <input type="hidden" name="time_zone1" id="time_zone1" value="{{$office->time_zone}}" data-validation="" data-name="time_zone1" />
                                                  </div>
                                                  <div class="form-group">
                    <label>Time Zone</label>
                    <select name="time_zone" id="time_zone" data-validation="required" data-name="Time zone" class="form-control">
                    	<option value="">Select Time Zone</option>
                        @foreach($list_items as $item)
                        	<option value="{{$item['name']}}">{{$item['name']}} ({{$item['offset']}})</option>
                        @endforeach
                    </select>
                    <span class="error_message"></span>
                </div>
                <div class="form-group">
                    <label>Head Quarter</label>
                    <select name="head_quarter" data-validation="required" data-name="Head Quarter" class="form-control">
                    	<option value="">Select Option</option>
                    	<option value="0" <?php if($office->head_quarter == 0){?>selected<?php ;}?>>No</option>
                    	<option value="1" <?php if($office->head_quarter == 1){?>selected<?php ;}?>>Yes</option>
                    </select>
                    <span class="error_message"></span>
                </div>
                <div class="form-group">
                    <label>Address</label>
                    <input name="address" class="form-control" data-validation="required" data-name="Address" value="{{$office->address}}" >
                    <span class="error_message"></span>
                </div>

                  <div class="form-group">
                     <label>Ip Addresses</label>
                                    <select id="ip-addresses" name="ips[]" multiple="multiple" class="form-control" >
                                       @foreach ($ips as $ip)
                                            <option value="{!! $ip -> ip_address !!}" selected="" >{!! $ip -> ip_address !!}</option>
                                       @endforeach
                                    </select>
                                    </div>
                
                <div class="form-group">
                     <label>Locations</label>
                                    <select id="locations" name="locations[]" multiple="multiple" class="form-control" >
                                       @foreach ($locations as $location)
                                            <option value="{!! $location->id !!}" selected="" >{!! $location -> name !!}</option>
                                       @endforeach
                                    </select>
                                    <br><span class="btn btn-primary btn-sm" id="show-modal">Add Location</span>
                                    </div>
                
                
                
                
                
                </p>
                
                                            </div>
                                            
                                            </div>
            

            </div>
            <div class="form-actions">
                <div class="btn-set pull-right">
                    <button type="submit" class="btn btn-lg green"  >Save</button>
                </div>
            </div>
        </div>
        <input type="reset" class="hide resetForm" >
        </form>
        <!-- END FORM-->
    </div>
</div>
<!-- Button trigger modal -->

<!-- Modal -->
<div class="modal fade" id="t-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Add Location</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">

<input type="hidden" name="office_id" id="office_id"  data-validation="" data-name="office_id" value="{{$office ->id}}"/>
                    <label>Name</label>
                    
                    <input id="location-name"  class="form-control" data-validation="required" data-name="Name" value="" >
                    <span class="error_message"></span>
                    <br>
                    <label>Address</label>
                    <input id="location-address" class="form-control" data-validation="required" data-name="Address" value="" >
<br>

                    <div id="map"></div>
                    
                    <br>

                                        <span class="error_message"></span>
                                        <br>
                    <label>Lng</label>
                    <input name="lng" id="lng" class="form-control" data-validation="required" data-name="lng" value="" >
                    <span class="error_message"></span>
                    <br>
                    <label>Lat</label>
                    <input name="lat" id="lat" class="form-control" data-validation="required" data-name="Lat" value="" >
                    <span class="error_message"></span>
                    <br>
                    <label>Maximum Distance "M"</label>
                    <input name="max_distance" id="max_distance" class="form-control" data-validation="required" data-name="Max_distance" value="" >
                    <span class="error_message"></span>




      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" id="save-location">Save</button>
      </div>
    </div>
  </div>
</div>

<script>
    
</script>


@include('quizzes.templates')

