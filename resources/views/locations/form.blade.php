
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
        <form action="{{route('admin.locations.save')}}" method="post" class="ajax_form">
        <div  id="main-form" novalidate method="POST" class="larajsval form"> 
            <div class="form-body">
            <div class="mt-element-ribbon bg-grey-steel">
                                                <div class="ribbon ribbon-border-hor ribbon-clip ribbon-color-primary uppercase">
                                                    <div class="ribbon-sub ribbon-clip"></div> Main Info </div>
                                                <p class="ribbon-content">
                                                <div class="form-group">
                                                <div class="form-group">
                                                @if(Auth::user()->role_id == 1)
                                                <div class="form-group">
                    <label>Office</label>
                    <select name="office_id" data-validation="required" data-name="Office" class="form-control">
                    	<option value="">Select Office</option>
                        @foreach($offices as $office)
                    	<option value="{{$office->id}}" <?php if($office->id == $location->office_id){?>selected<?php ;}?>>{{$office->name}}</option>
                        @endforeach
                    </select>
                    <span class="error_message"></span>
                </div>
                								@endif
                                                @if(Auth::user()->role_id == 2)
                    							<input type="hidden" name="office_id" id="office_id" value="{{Auth::user()->office_id}}"  data-validation="" data-name="office_id"  />
                								@endif
                                                  <div class="form-group">
                    <label>Name</label>
                    <input type="hidden" name="company_id"  data-validation="" data-name="company_id" value="{{Auth::user()->company_id}}"/>
                    <input name="name" class="form-control" data-validation="required" data-name="Name" value="{{$location->name}}" >
                    <span class="error_message"></span>
                    <br>
                    <label>Address</label>
                    <input name="address" class="form-control" data-validation="required" data-name="Address" value="{{$location->address}}" >
<br>

                    <div id="map"></div>
                    
                    <br>
                    
                    <script>
  // Get element references
 
  
</script>

                    <span class="error_message"></span>
                    <br>
                    <label>Lng</label>
                    <input name="lng" id="lng" class="form-control" data-validation="required" data-name="lng" value="{{$location->lng}}" >
                    <span class="error_message"></span>
                    <br>
                    <label>Lat</label>
                    <input name="lat" id="lat" class="form-control" data-validation="required" data-name="Lat" value="{{$location->lat}}" >
                    <span class="error_message"></span>
                    <br>
                    <label>Maximum Distance "M"</label>
                    <input name="max_distance" id="max_distance" class="form-control" data-validation="required" data-name="Max_distance" value="{{$location->max_distance}}" >
                    <span class="error_message"></span>
                    <input type="hidden" name="id" id="hiddenField" value="{{$location->id}}" data-validation="" data-name="id" />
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
