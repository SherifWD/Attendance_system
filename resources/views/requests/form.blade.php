<div class="portlet box green">
    <div class="portlet-title">
        <div class="caption">
            <i class="fa fa-gift"></i> New Permission </div>
        <div class="tools">
            <a href="javascript:;" class="collapse"> </a>
        </div>
    </div>
    <div class="portlet-body form">
        <!-- BEGIN FORM-->
        <form action="{{route('admin.requests.save')}}" method="post" class="ajax_form">
        <div  id="main-form" novalidate method="POST" class="larajsval form"> 
            <div class="form-body">
            <div class="mt-element-ribbon bg-grey-steel">
                                                <div class="ribbon ribbon-border-hor ribbon-clip ribbon-color-primary uppercase">
                                                    <div class="ribbon-sub ribbon-clip"></div> Permission Request </div>
                                                <p class="ribbon-content">
                                                <div class="form-group">
                                                  <div class="form-group">
                    <label>Day</label>
                    <input name="permission_date" data-validation="required" data-name="Date" type="text" class="form-control datePicker" >
                    <span class="error_message"></span>
                </div>
                                                  <div class="form-group">
                                                                      

                </br>
                <div class="row">
                <div class="col-md-6">
                
                	From
                    <input name="permission_from" class="form-control timepicker timepicker-no-seconds" data-validation="required" data-name="From" value="12:00 AM"  >
                    <span class="error_message"></span>
                    </div>
                    <div class="col-md-6">
                	To
                    
                    <input name="permission_to" class="form-control timepicker timepicker-no-seconds" data-validation="required" data-name="To" value="12:00 AM"  >
                    <span class="error_message"></span>
                    </div>
                    </div>
                    
                    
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
