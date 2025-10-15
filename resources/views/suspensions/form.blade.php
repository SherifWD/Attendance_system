<div class="portlet box green">
    <div class="portlet-title">
        <div class="caption">
        <i class="fa fa-gift"></i> New </div>
        <div class="tools">
            <a href="javascript:;" class="collapse"> </a>
        </div>
    </div>
    <div class="portlet-body form">
        <!-- BEGIN FORM-->
        <form action="{{route('admin.suspension.save')}}" method="post" class="ajax_form">
            <input type="hidden" name="id" id="id" value="{{$suspension->id}}" />
            <div  id="main-form" novalidate method="POST" class="larajsval form">
                <div class="form-body">
                    <div class="mt-element-ribbon bg-grey-steel">
                        <div class="ribbon ribbon-border-hor ribbon-clip ribbon-color-primary uppercase">
                            <div class="ribbon-sub ribbon-clip"></div>
                            Suspension
                        </div>
                        <p class="ribbon-content">
                            <div class="form-group">
                                <label>Employee Name</label>
                                <select name="suspended_employee" {!! ($currentEmployee)? 'disabled=disabled':'' !!} data-validation="required" data-name="This Field" class="form-control">
                                    <option value="">Select Employee</option>
                                    @foreach($employees as $employee)
                                    <option  value="{{$employee->id}}" {!! ($suspension->user_id == $employee->id)? 'selected=selected':''  !!} >{{$employee->name}}</option>
                                    @endforeach
                                </select>
                                <span class="error_message"></span>
                            </div>
                            <div class="form-group">
                                <label>Date From</label>
                                <input name="suspend_from" class="form-control datePicker" data-validation="required" data-name="Date From" {{(isset($suspension->start_date))? "value=".date("m/d/Y",strtotime($suspension->start_date)):''}}
                                {{(isset($suspension->start_date))? "disabled=disabled": ""}} />
                                <span class="error_message"></span>
                            </div>
                            <div class="form-group">
                                <label>Date To</label>
                                <input name="suspend_to" class="form-control datePicker" data-name="Date To" {{(isset($suspension->end_date))? "value=".date("m/d/Y",strtotime($suspension->end_date)): ""}}
                                {{(isset($suspension->start_date))? "disabled=disabled": ""}} />
                                <span class="error_message"></span>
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