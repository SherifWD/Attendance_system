<div class="portlet box grey-cascade">
    <div class="portlet-title">
        <div class="caption">
            <i class="fa fa-globe"></i>Locations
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
                    <a href="{{route('admin.locations.init')}}" class="pjax-link" >
                        <button class="btn green" id="add_new" data-action="{{route('admin.locations.init')}}">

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
                  Name
              </th>
              <th valign="middle">Address</th>
              <th valign="middle">Location Type</th>
              <th valign="middle">
                Action
            </th>
        </tr>
    </thead>
    <tbody>
        @foreach($locations as $location)
        <tr class="odd gradeX" id="data-row-{{$location->id}}">
          <td valign="middle">
              {{$location->name}}
          </td>
          <td valign="middle">{{$location->address}}</td>
          <td valign="middle">{!! $location->is_office ? 'Office' : 'Normal' !!}</td>              
          <td valign="middle">
            <a href="{{route('admin.locations.edit',['id'=>$location->id])}}" class="btn green pjax-link" ><i class="fa fa-edit"></i> Edit</a> 
            <a href="#" data-action="{{route('admin.locations.delete',['id'=>$location->id])}}"  class="btn red delete_single" ><i class="fa fa-remove"></i> Delete</a> 
        </td>
    </tr>
    @endforeach

</table>
</div>
</div>