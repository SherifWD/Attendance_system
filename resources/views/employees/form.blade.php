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
        <form action="{{route('admin.employees.save')}}" method="post" class="ajax_form">
        <div  id="main-form" novalidate method="POST" class="larajsval form"> 
            <div class="form-body">
            <div class="mt-element-ribbon bg-grey-steel">
                                                <div class="ribbon ribbon-border-hor ribbon-clip ribbon-color-primary uppercase">
                                                    <div class="ribbon-sub ribbon-clip"></div> Main Info </div>
                                                <p class="ribbon-content">
                                                <div class="form-group">
                                                @if(Auth::user()->role_id == 1)
                                                <div class="form-group">
                    <label>Office</label>
                    <select name="office_id" data-validation="required" data-name="Office" class="form-control">
                    	<option value="">Select Office</option>
                        @foreach($offices as $office)
                    	<option value="{{$office->id}}" <?php if($office->id == $employee->office_id){?>selected<?php ;}?>>{{$office->name}}</option>
                        @endforeach
                    </select>
                    <span class="error_message"></span>
                </div>
                								@endif
                                                @if(Auth::user()->role_id == 2)
                    							<input type="hidden" name="office_id" id="office_id" value="{{Auth::user()->office_id}}"  data-validation="" data-name="office_id"  />
                								@endif
                                                <div class="form-group">
                    <label>Department</label>
                    <select name="department_id" data-validation="required" data-name="Department" class="form-control options_dependent" data-depending-on="office_id">
                    	<option value="" >Select Department</option>
                        @foreach($departments as $department)
                    	<option   data-depending-value="{{$department->office_id}}" value="{{$department->id}}" <?php if($department->id == $employee->department_id){?>selected<?php ;}?>>{{$department->name}}</option>
                        @endforeach
                    </select>
                    <span class="error_message"></span>
                </div>
                <div class="form-group">
                    <label>Role</label>
                    <select name="role_id" data-validation="required" data-name="Role" class="form-control">
                    	<option value="">Select Role</option>
                        @foreach($roles as $role)
                    	<option  value="{{$role->id}}" <?php if($role->id == $employee->role_id){?>selected<?php ;}?>>{{$role->name}}</option>
                        @endforeach
                    </select>
                    <span class="error_message"></span>
                </div>
                <div class="form-group">
                    <label>Position</label>
                    <select name="position_id" data-validation="required" data-name="Position" class="form-control options_dependent" data-depending-on="office_id">
                    	<option value="">Select Position</option>
                        @foreach($positions as $position)
                    	<option data-depending-value="{{$position->office_id}}" value="{{$position->id}}" <?php if($position->id == $employee->position_id){?>selected<?php ;}?>>{{$position->name}}</option>
                        @endforeach
                    </select>
                    <span class="error_message"></span>
                </div>
                <div class="form-group">
                    <label>Attendance Profile</label>
                    <select name="att_profile_id" data-validation="required" data-name="Profile" class="form-control options_dependent" data-depending-on="office_id">
                    	<option value="">Select Profile</option>
                        @foreach($profiles as $profile)
                    	<option data-depending-value="{{$profile->office_id}}"  value="{{$profile->id}}" <?php if($profile->id == $employee->att_profile_id){?>selected<?php ;}?>>{{$profile->name}}</option>
                        @endforeach
                    </select>
                    <span class="error_message"></span>
                </div>
                <div class="form-group">
                    <label>Direct Manager</label>
                    <select name="manager_id" data-validation="required" data-name="Manager" class="form-control options_dependent" data-depending-on="office_id">
                    	<option value="">Select Manager</option>
                        @foreach($managers as $manager)
                    	<option data-depending-value="<?php if($manager->office_id == 0){?>force_show<?php ;}else{?>{{$manager->office_id}}<?php ;}?>" value="{{$manager->id}}" <?php if($manager->id == $employee->manager_id){?>selected<?php ;}?>>{{$manager->name}}</option>
                        @endforeach
                    </select>
                    <span class="error_message"></span>
                </div>
                <div class="form-group">
                    <label>Copied Managers</label>
                    <select name="copied_managers[]" data-validation="required" data-name="Manager" class="form-control  select2-multiple select2 copied_managers options_dependent" data-depending-on="office_id" multiple>
              
                        @foreach($managers as $manager)
                    	<option data-depending-value="<?php if($manager->office_id == 0){?>force_show<?php ;}else{?>{{$manager->office_id}}<?php ;}?>" value="{{$manager->id}}" <?php if(in_array($manager->id, $entries) ){?>selected="selected"<?php ;}?>>{{$manager->name}}</option>
                        @endforeach
                    </select>
                    <span class="error_message"></span>
                </div>
                                                  <div class="form-group">
                    <label>Name</label>
                    <input name="name" class="form-control" data-validation="required" data-name="Name" value="{{$employee->name}}"  >
                    <span class="error_message"></span>
                    <input type="hidden" name="id" id="id" value="{{$employee->id}}"  data-validation="" data-name="id"  />
                    <input type="hidden" name="company_id" id="company_id" value="{{Auth::user()->company_id}}"  data-validation="" data-name="company_id"  />
                                                  </div>
                <div class="form-group">
                    <label>Email</label>
                    <input name="email" type="text" data-validation="required,email" data-name="Email"  class="form-control" value="{{$employee->email}}"  >
                    <span class="error_message"></span>
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input name="phone" data-validation="required,number" data-name="Phone" class="form-control" value="{{$employee->phone}}"  >
                    <span class="error_message"></span>
                </div>
                <div class="form-group">
                    <label>password</label>
                    <input name="password" data-validation="required" data-name="password" type="password" class="form-control" value="{{$employee->dec_password}}"  >
                    <span class="error_message"></span>
                </div>
                <div class="form-group">
                    <label>Retype Password</label>
                    <input name="password2" data-validation="required,match.password" data-name="password" type="password" class="form-control" value="{{$employee->dec_password}}" >
                    <span class="error_message"></span>
                </div>
                <div class="form-group">
                    <label>Start calculating absence for this user from</label>
                    <input name="starts_at" data-validation="required" data-name="Thi field" type="text" class="form-control datePicker" value="<?php if(isset($employee->starts_at)){echo date("m/d/Y",strtotime($employee->starts_at));}?>" >
                    <span class="error_message"></span>
                </div>
                
                
                
                
                
                
                
                
                </p>
                
                                            </div>
                                            
                                            </div>
                                            <div class="mt-element-ribbon bg-grey-steel">
                                                <div class="ribbon ribbon-border-hor ribbon-clip ribbon-color-primary uppercase">
                                                    <div class="ribbon-sub ribbon-clip"></div> Work From Home Policy </div>
                                                <p class="ribbon-content"><div class="form-group">
                    <label>Can Work From Home</label>
                    <select name="can_work_home" data-validation="required" data-name="This field" class="form-control">
                    	<option value="">Select Option</option>
                    	<option value="1" <?php if(1 == $employee->can_work_home){?>selected<?php ;}?>>Yes</option>
                    	<option value="0" <?php if(0 == $employee->can_work_home){?>selected<?php ;}?>>No</option>
                    </select>
                    <span class="error_message"></span>
                </div>
                <div class="form-group dependent" data-depending-on= "can_work_home" data-depending-value="1">
                    <label>Maximum Days Per Week</label>
                    <input name="max_homeDays_per_week" class="form-control" data-validation="required,number" data-name="This Field" value="{{$employee->max_homeDays_per_week}}" >
                    <span class="error_message"></span>
                                                  </div>
                                                  <div class="form-group dependent" data-depending-on= "can_work_home" data-depending-value="1">
                    <label>Allow Flexible Work From Home System</label>
                    <select name="flexible_home" data-validation="required" data-name="This field" class="form-control">
                    	<option value="">Select Option</option>
                    	<option value="1" <?php if(1 == $employee->flexible_home){?>selected<?php ;}?>>Yes</option>
                    	<option value="0" <?php if(0 == $employee->flexible_home){?>selected<?php ;}?>>No</option>
                    </select>
                    <span class="error_message"></span>
                </div>
                <div class="form-group dependent" data-depending-on= "flexible_home" data-depending-value="0">
                    <label>Can Exchange From Home Days</label>
                    <select name="can_ex_days" data-validation="required" data-name="This field" class="form-control">
                    	<option value="">Select Option</option>
                    	<option value="1" <?php if(1 == $employee->can_ex_days){?>selected<?php ;}?>>Yes</option>
                    	<option value="0" <?php if(0 == $employee->can_ex_days){?>selected<?php ;}?>>No</option>
                    </select>
                    <span class="error_message"></span>
                </div>
                <div class="form-group dependent" data-depending-on= "flexible_home" data-depending-value="0">
  <label>Default Work from home days</label>
  <select id="home_days" name="home_days[]" data-validation="required" data-name="Home Days" class="form-control select2-multiple select2" multiple>
                                            <optgroup label="Weekends">
                                            	
                                                <option value="Saturday" <?php  if (strpos($employee->home_days, 'Saturday') !== false) {?>selected="selected"<?php ;}?>>Saturday</option>
                                                <option value="Sunday" <?php  if (strpos($employee->home_days, 'Sunday') !== false) {?>selected="selected"<?php ;}?>>Sunday</option>
                                                <option value="Monday" <?php  if (strpos($employee->home_days, 'Monday') !== false) {?>selected="selected"<?php ;}?>>Monday</option>
                                                <option value="Tuesday" <?php  if (strpos($employee->home_days, 'Tuesday') !== false) {?>selected="selected"<?php ;}?>>Tuesday</option>
                                                <option value="Wednesday" <?php  if (strpos($employee->home_days, 'Wednesday') !== false) {?>selected="selected"<?php ;}?>>Wednesday</option>
                                                <option value="Thursday" <?php  if (strpos($employee->home_days, 'Thursday') !== false) {?>selected="selected"<?php ;}?>>Thursday</option>
                                                <option value="Friday" <?php  if (strpos($employee->home_days, 'Friday') !== false) {?>selected="selected"<?php ;}?>>Friday</option>
                                            </optgroup>
                                        </select>
  <span class="error_message"></span> </div>
                
                                                </p>
                                            
                                            </div>



                                            @if($employee ->getProfile && $employee ->getProfile ->allow_locations_custom_override)
                                            <div class="mt-element-ribbon bg-grey-steel">
                                                <div class="ribbon ribbon-border-hor ribbon-clip ribbon-color-primary uppercase">
                                                    <div class="ribbon-sub ribbon-clip"></div> Override sign in locations for workdays</div>
                                                <p class="ribbon-content">


@foreach($workdays as $workday)
              <label>{!! $workday  !!}</label> <select id="workdays[1]" name="{!! $workday !!}[]" data-validation="required" data-name="" class="form-control select2-multiple select2" style="width: 100%" multiple>
                                            <optgroup label="Workdays">
                                              

                                                @foreach($locations as $location)
                                                    <option value="{!! $location ->id !!}" <?php  if (in_array(['location_id' => $location->id, 'workday' => $workday ], $employee_workdays_locations)) {?>selected="selected"<?php ;}?>>{!! $location ->name !!}</option>                                                
                                                @endforeach
                                            </optgroup>
                                        </select>
<br>
                                       @endforeach
                
                                                </p>
                                            
                                            </div>

                                            @endif
            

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
