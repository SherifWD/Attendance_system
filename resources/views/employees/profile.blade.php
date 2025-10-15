<div style="padding:30px;">
  <div class="row">
    <div class="col-md-3">
      <div class="profile-sidebar">
        <!-- PORTLET MAIN -->
        <div class="portlet light profile-sidebar-portlet ">
          <!-- SIDEBAR USERPIC -->
          <div class="profile-userpic">
          <img src="/images/user.png" class="img-responsive" alt=""> </div>
          <!-- END SIDEBAR USERPIC -->
          <!-- SIDEBAR USER TITLE -->
          <div class="profile-usertitle">
           {{-- <div class="profile-usertitle-name"> {{$employee->name}} </div>--}}
            <div class="profile-usertitle-job"> {{$employee->getPosition->name}} </div>
          </div>
          <!-- END SIDEBAR USER TITLE -->
          <!-- SIDEBAR BUTTONS --><!-- END SIDEBAR BUTTONS -->
          <!-- SIDEBAR MENU --><!-- END MENU -->
        </div>
        <!-- END PORTLET MAIN -->
        <!-- PORTLET MAIN --><!-- END PORTLET MAIN -->
      </div>
    </div>
    <div class="col-md-2">
      <div class="portlet sale-summary">
        <div class="portlet-title">
          <div class="caption font-red sbold"> Credit
          </div>
          <div class="tools">
            
          </div>
        </div>
        <div class="portlet-body">
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td align="left" valign="middle">Normal Leaves</td>
              <td align="left" valign="middle" class="normal_leaves">{{$remaining_normal_leaves}}</td>
            </tr>
            <tr>
              <td align="left" valign="middle">Emergency Leaves</td>
              <td align="left" valign="middle" class="emergency_leaves">{{$remaining_emergency_leaves}}</td>
            </tr> 
            <tr class="dependent" data-depending-on = "year" data-depending-value="{{date('Y')}}">
              <td align="left" valign="middle">This month Permissions </td>
              <td align="left" valign="middle">{{$remaining_permissions}}</td>
            </tr>
          </table>
        </div>
      </div>
    </div>
    <div class="col-md-7">
      <div class="portlet box green">
        <div class="portlet-title">
          <div class="caption">
          <i class="fa fa-gift"></i> {{$employee->name}} Penalties  </div>
          <div class="tools">
            <a href="javascript:;" class="collapse"> </a>
          </div>
        </div>
        <div class="portlet-body form" >
          <div style="padding:20px;">
            <table class="table table-striped table-bordered table-hover table-dt penalties" id="table-dt " >
              <thead>
                <tr class="tr-head">
                  <th valign="middle">Date</th>
                  <th valign="middle">Deducted days</th>
                  <th valign="middle">Deducted From</th>
                  <th valign="middle">Penalty type </th>
                </tr>
              </thead>
              <tbody >
                @foreach($penalties as $penalty)
                <tr class="odd gradeX" id="data-row-{{$penalty->id}}">
                  <td valign="middle">
                    
                    {{ Carbon\Carbon::parse($penalty->date)->format('l d, M Y') }}
                    
                  </td>
                  <td valign="middle">
                    {{$penalty->quantity}}
                  </td>
                  <td valign="middle">
                    {{$penalty->deducted_from}}
                  </td>
                  <td valign="middle" class="capitalize">
                    {{$penalty->penalty_reason}}
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
            <strong>Total Normal Leaves :
            <span class="total_normal_leaves">{{$total_normal_leave_quanitiy ? $total_normal_leave_quanitiy : 0  }}</span>
            </strong>
            <br/>
            <strong>Total Salary :
            <span class="total_salary">{{$total_salary_quanitiy ? $total_salary_quanitiy : 0}}</span>
            </strong>
          </div>
        </div>
      </div>
    </div>
    
  </div>
  <div class="row">
    <div class="col-md-12">
      
    </div>
    
    
  </div>
</div>
<div class="hidden" id="hidden">
  <table>
    <tr class="penalty_row">
                  <td valign="middle" class="date">Date</td>
                  <td valign="middle" class="deducted_days">Deducted days</td>
                  <td valign="middle" class="deducted_from">Deducted From</td>
                  <td valign="middle" class="penalty_type">Penalty type </td>
                </tr>
  </table>
  </div>