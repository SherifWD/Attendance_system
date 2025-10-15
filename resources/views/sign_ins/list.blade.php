<style type="text/css">
    .dt-buttons{
      display: block !important;
      float: left !important;
      margin-top: auto !important;
    }

</style>
<div class="portlet box grey-cascade">
  <div class="portlet-title">
    <div class="caption">
      <i class="fa fa-globe"></i>Sign Ins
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
          <div class="hide btn-group">
            <a href="{{route('admin.sign_ins.init')}}" class="pjax-link" >
              <button class="btn green" id="add_new" >
              Add New <i class="fa fa-plus"></i>
              </button>
            </a>
          </div>
        </div>
        <div class="col-md-6"></div>
      </div>
    </div>
    <!-- advanced search -->
    <div class="col-md-4">
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tbody>
          <tr>
            <td>Date</td>
            <td>
              <input class="datePicker element" name="date_from" data-input="date_from" placeholder="From Date" type="text" style="width:100%" />
              <input class=" datePicker element" name="date_to" data-input="date_to" placeholder="To Date" type="text" style="width:100%;margin-top: 10px " />
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="col-md-4">
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tbody>
          <tr>
            <td class="search-font-color">Employee</td>
            <td>
              <input class="element" name="employee" data-input="employee" type="text" style="width:100%">
            </td>
          </tr>
          <tr>
            <td class="search-font-color">Work from home</td>
            <td>
                <select class="element" name="from_home" data-input="from_home" style="width: 100%; margin-top: 10px;">
                  <option value="">Select Option</option>
                  <option value="1">Yes</option>
                  <option value="0">No</option>
                </select> 
            </td>
          </tr>
        </tbody>
      </table>
    </div>
    
    <div class="col-md-4">
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tbody>
          <tr>
            <td class="search-font-color">Status</td>
            <td>
              <select class="element" name="status" data-input="status" style="width:100%">
                <option value="">Select Status</option>
                <option value="Ontime">Ontime</option>
                <option value="Minor Tardiness">Minor Tardiness</option>
                <option value="Major Tardiness">Major Tardiness</option>
                <option value="Absent">Absent</option>
                <option value="Leave">Leave</option>
                <option value="Weekend">Weekend</option>
                <option value="Holiday">Holiday</option>
              </select> 
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="col-md-12">
      <input class="btn search btn-success" id="search" type="button"
      style="float:right; margin-bottom:10px;"
      value="Search"/>
    </div>

    <table class="table table-striped table-bordered table-hover table-dt" id="table-dt-sever-side" >
      <thead>
        <tr class="tr-head">
          <th valign="middle" name="employee">Employee</th>
          <th valign="middle" name="date">Date</th>
          <th valign="middle" name="sign_in_time">Sign in time</th>
          <th valign="middle" name="sign_out_time">Sign out time</th>
          <th valign="middle" name="duration">Duration</th>
          <th valign="middle" name="status">Status</th>
          <th valign="middle" name="from_home">From home </th>
          <th valign="middle" name="details">Details</th>
          <th valign="middle" name="actions">Actions</th>
        </tr>
      </thead>
      <tbody>
      </tbody>
    </table>
  </div>
</div>