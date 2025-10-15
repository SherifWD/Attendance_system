<div class="portlet box green">
    <div class="portlet-title">
        <div class="caption">
            <i class="fa fa-ban"></i> Activation Request </div>
        <div class="tools">
            <a href="javascript:;" class="collapse"> </a>
        </div>
    </div>
    <div class="portlet-body form">
        <!-- BEGIN FORM-->
        <form action="{{route('admin.employees.saveActivation')}}" id="activation-form" method="post" class="ajax_form">
        <div  id="main-form" novalidate method="POST" class="larajsval form"> 
            <div class="form-body">
            <div class="mt-element-ribbon bg-grey-steel">
                <div class="ribbon ribbon-border-hor ribbon-clip ribbon-color-primary uppercase">
                    <div class="ribbon-sub ribbon-clip">
                    </div> Activation </div>
                        <p class="ribbon-content">
                        <div class="form-group">
                                                      
                    <div class="form-group">
                                                                          
                    </br>
                    <div class="row">
                        <div class="col-md-6">
                        	Choose Day 
                            <input name="end_date" class="form-control datePicker" data-validation="required" data-name="Day">
                            <input type="hidden" name="id" value="{{$emp_id}}">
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
                    <button type="submit" class="btn btn-lg green" data-action="admin/employees/saveActivation" class="activation">Save</button>
                </div>
            </div>
        </div>
        </form>
        <!-- END FORM-->
    </div>
</div>
