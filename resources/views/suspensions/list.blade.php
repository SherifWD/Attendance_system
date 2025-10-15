<div class="portlet box grey-cascade">
    <div class="portlet-title">
        <div class="caption">
            <i class="fa fa-globe"></i>Suspension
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
                    <a href="{{route('admin.suspension.init')}}" class="pjax-link" >
                        <button class="btn green" id="add_new" data-action="{{route('admin.suspension.init')}}">
                            Add New <i class="fa fa-plus"></i>
                        </button>      
                        </a>                  
                    </div>
                </div>
                <div class="col-md-6"></div>
            </div>
        </div>
        <table class="table table-striped table-bordered table-hover table-dt" id="table-dt" >
            <thead>
                <tr class="tr-head">
                  <th valign="middle">
                      Employee
                  </th>
                  <th valign="middle">Start Date</th>
                  <th valign="middle">End Date</th>
                    <th valign="middle">
                        Created at
                    </th>
                    <th valign="middle">
                        Action
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach($suspensions as $suspension)
                <tr class="odd gradeX" id="data-row-{{$suspension->id}}">
                  <td valign="middle">
                      {{$suspension->name}}
                    </td>
                  <td valign="middle">
                  {{$suspension->start_date}}
                  </td>
                  <td valign="middle">
                  {{$suspension->end_date}}
                  </td>
                    <td valign="middle">
                        {{$suspension->created_at}}
                    </td>
                    <td valign="middle">
                        <a href="#" data-id='{{$suspension->id}}' data-action="{{route('admin.suspension.delete',['id'=>$suspension->id])}}"  class="btn red delete_singleee" id="delete_suspension" ><i class="fa fa-remove"></i> Delete</a> 
                    </td>
                </tr>
                @endforeach

        </table>
    </div>
</div>