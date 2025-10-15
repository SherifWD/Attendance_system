<?php 
function overtimeSecondsToTime($seconds) {
		$hours = $seconds/60/60;
		$fraction = $hours - floor($hours);
		$hours = floor($hours);
		$mins = $fraction*60;
		$fraction = $mins - floor($mins);
		$mins = floor($mins);
		$secs = round($fraction*60);
		return $hours.":".$mins.":".$secs;	
}
?>
<div class="portlet box grey-cascade">
    <div class="portlet-title">
        <div class="caption">
            <i class="fa fa-globe"></i>{{$type}}
        </div>
        <div class="tools">
            <a href="javascript:;" class="collapse">
            </a>
        </div>
    </div>
    <div class="portlet-body">
      <div class="table-toolbar">
            <div class="row">
                <div class="col-md-6">
                    <div class="btn-group">
                                    
                    </div>
                </div>
                <div class="col-md-6"></div>
            </div>
        </div>
        @if($type!="Overtime_report")
            <table class="table table-striped table-bordered table-hover table-dt" id="table-dt" >
                <thead>
                    <tr class="tr-head">
                        <th valign="middle">Employee</th>
                        <th valign="middle">Type</th>
                        <?php if($type == "Permissions"  || $type == "Alls" || $type == "Half Day" || $type == "Home" || $type == "Overtime"){?>
                        <th valign="middle">Day</th>
                        <?php ;}?>
                        <?php if($type == "Permissions"  || $type == "Alls" || $type == "Overtime" || $type == "Normal Leaves" || $type == "Emergency Leaves"){?>
                        <th valign="middle">From </th>
                        <th valign="middle">To </th>
                        <th valign="middle">Interval</th>
                        <?php ;}?>
                      
                        <?php if($type == "Half Day"  || $type == "Alls" || $type == "Home"){?>
                        <th valign="middle">
                        @if($type == "Half Day" || $type == "Alls")
                        	Half
                          @endif
                          @if($type == "Home")
                        	Exchanged day
                          @endif
                        </th>
                        <?php ;}?>
                        <th valign="middle">Requested for</th>
                        <th valign="middle">Status</th>
                        @if($type == "Alls")
                          <th valign="middle">Exchanged day</th>
                        @endif                  
                        <th valign="middle">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reqs as $req)
                        <tr class="odd gradeX" id="data-row-{{$req->id}}">
                            <td valign="middle">
                                {{$req->name}}
                            </td>
                            <td valign="middle">
                              	<?php $req_type = str_replace("ves","ve",$req->type);
                      						$req_type= str_replace("ns","n",$req_type);
                      						echo str_replace("Home","Work From Home",$req_type);
                      					?>
                            </td>
                            @if($type == "Permissions"  || $type == "Alls" || $type == "Half Day"  || $type == "Home" || $type == "Overtime")
                                <td valign="middle">{{$req->req_day}}</td>
                            @endif
                            <?php if($type == "Permissions"  || $type == "Alls" || $type == "Overtime" || $type == "Normal Leaves" || $type == "Emergency Leaves"){?>
                                <td valign="middle">
                                    <?php if($req->type == "Emergency Leaves" || $req->type == "Normal Leaves"){?>
                                    <?php echo date("Y-m-d",strtotime($req->time_from));?>
                                    <?php ;}else{?>
                                    {{$req->time_from}}
                                    <?php ;}?>
                                </td>
                                <td valign="middle">
                                    <?php if($req->type == "Emergency Leaves" || $req->type == "Normal Leaves"){?>
                                    <?php echo date("Y-m-d",strtotime($req->time_to));?>
                                    <?php ;}else{?>
                                    {{$req->time_to}}
                                    <?php ;}?>
                                </td>
                                <td valign="middle">
          				                  @if(isset($req->interval_in_days))
                                        {{$req->interval_in_days}} Day(s)
                                    @endif
                                    @if(isset($req->interval_in_time))
                                        {{$req->interval_in_time}}
                                    @endif
          				                  @if($req->type == "Overtime" && $req->status == 2)
                                        <form action="{{route('admin.reqs.edit_signout_interval')}}" method="post" class="ajax_form">
                                            <input type="hidden" name="id" value="{{$req->id}}" />
                                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                                <tr>
                                                    <td align="left" valign="middle">
                                                        <input name="interval_in_time" class="form-control timepicker timepicker-24" data-validation="required" data-name="From" value="{{$req->interval_in_time}}" >
                                                        <span class="error_message"></span>
                                                    </td>
                                                    <td width="50" align="left" valign="middle">
                                                        <button type="submit" class="btn btn-lg green"  ><i class="fa fa-check"></i></button>
                                                    </td>
                                                </tr>
                                            </table>
                                        </form>
                                    @endif
                                </td>
                            <?php ;}?>
                        
                            @if($type == "Half Day" || $type == "Home" )
                                <td valign="middle">{{$req->add_info}}</td>
                            @endif

                            @if($type == "Alls" && $req->type == "Half Day")
                                <td valign="middle">{{$req->add_info}}</td>
                            @elseif(isset($history))
                                <td></td>
                            @endif
                        
                            <td valign="middle">
                              @if($req->type == "Half Day" || $req->type == "Home" || $req->type == "Permissions" || $req->type == "Overtime")
                                  {{$req->req_day}}
                              @else
                                  From {{$req->time_from}} To {{$req->time_to}}
                              @endif
                            </td>
                            <td valign="middle">
                      				  <?php $req_status = str_replace("1","Accepted", $req->status);
                      				  		$req_status = str_replace("2","Pending", $req_status);
                      						echo str_replace("0","Rejected", $req_status);
                      				  ?>
                            </td>

                            @if($type == "Alls" && $req->type == "Work From Home")
                                <td valign="middle">{{$req->add_info}}</td>
                            @elseif(isset($history))
                                <td></td>
                            @endif
            
                            <td valign="middle">
                                @if($req->status == 2 && $type != "Alls" && $req->emp_id != Auth::user()->id)
                                    <a href="#" data-action="{{route('admin.reqs.accept',['id'=>$req->id])}}" class="btn green delete_single" ><i class="fa fa-check"></i> Accept</a> 
                                    <a href="#" data-action="{{route('admin.reqs.reject',['id'=>$req->id])}}" class="btn red delete_single" ><i class="fa fa-remove"></i> Reject</a> 
                                @endif
                                @if(($req->status == 2 || $req->status == 1) && ($req->taken == 0) && ($req->emp_id == Auth::user()->id))
                                    <?php
                                        $dayLimits = App\Http\Helpers\Helpers::getDayLimits(date('Y-m-d H:i:s'), $req->emp_id);
                                        $today = $dayLimits['start_of_day'];
                                    ?>
                                    @if(($req->type == "Emergency Leaves" || $req->type == "Normal Leaves") && (strtotime($req->time_from) <= strtotime($today)))
                                        <a href="#" data-action="{{route('admin.reqs.cancel',['id'=>$req->id])}}" data-id ="{{$req->id}}" data-end-date="{{date('Y-m-d', strtotime($req->time_to))}}" data-start-date="{{date('Y-m-d', strtotime($req->time_from))}}" class="btn red delete_leave_request" id="delete_leave_request_{{$req->id}}"><i class="fa fa-remove"></i> Cancel Request</a> 
                                    @else
                                        <a href="#" data-action="{{route('admin.reqs.cancel',['id'=>$req->id])}}" class="btn red delete_single" ><i class="fa fa-remove"></i> Cancel Request</a> 
                                    @endif
                                @endif
                            </td>
                        </tr>
                      @endforeach
                </tbody>
             </table>
        @else
            <form id="form1" name="form1" method="get" action="">
                <table width="50%" border="0" cellspacing="0" cellpadding="0">
                    <tr>
                        <td>Month</td>
                        <td><label for="month"></label>
                            <select name="month" id="month">
                                @for($i =1; $i<=12;$i++)
                                    <option value="{{$i}}" <?php if($_GET['month'] == $i){?> selected="selected"<?php ;}?>>{{$i}}</option>
                                @endfor
                            </select>
                        </td>
                        <td>Year</td>
                        <td>
                            <label for="year"></label>
                            <select name="year" id="year">
                                @for($i =2012; $i<=2050;$i++)
                                    <option value="{{$i}}" <?php if($_GET['year'] == $i){?> selected="selected"<?php ;}?>>{{$i}}</option>
                                @endfor
                            </select>
                        </td>
                        <td><input type="submit" name="button" class="btn btn-primary" id="button" value="Submit" /></td>
                    </tr>
                </table>
            </form>
            <table class="table table-striped table-bordered table-hover table-dt" id="table-dt" >
                <thead>
                      <tr class="tr-head">
                        <th valign="middle">Employee</th>
                        <th valign="middle">Interval</th>
                        <th valign="middle">Factor</th>
                        <th valign="middle">Actual Overtime </th>
                      </tr>
                </thead>
                <tbody>
                    @foreach($reqs as $req)
                        <tr class="odd gradeX" id="data-row">
                            <td valign="middle">
                                {{$req->name}}
                            </td>
                            <td valign="middle">{{$req->overtime_interval}}</td>
                            <td valign="middle">{{$req->overtime_payment_factor}}</td>
                            <td valign="middle"><?php
                                $parts = explode(":",$req->overtime_interval);
            				            $seconds = $parts[0]*60*60 + $parts[1]*60 + $parts[2];
            				            $result_in_seconds = $seconds * $req->overtime_payment_factor;
            				            echo overtimeSecondsToTime($result_in_seconds);?>
        				            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>