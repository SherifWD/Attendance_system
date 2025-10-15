$(document).on('ready pjax:success', function () {

  var column_data = [];
  var input_values = [];
  var form_element_names = $('.element').map(function () {
    return $(this).data('input');
});
  var datatable_obj = $("th").map(function () {
    return $(this).attr('name');
});
  $(document).on('click','#search',function(){
      input_values = [];
      sign_ins.draw();
  })
  $.each(datatable_obj, function (key, value) {
    column_data[key] = {"data": value}
});
  var sign_ins = $('#table-dt-sever-side').DataTable({
        //--@initialize-table-complete@--
        dom: 'Bfrtip',
        buttons: ['colvis'],
        "drawCallback": function (settings) {
            $('[data-toggle="tooltip"]').tooltip({

            });
        },
        columnDefs:[{targets:0,orderable : false},{targets:4,orderable : false},{targets:7,orderable : false}
        ,{targets:8,orderable : false}],
        processing: true,
        serverSide: true,
        bFilter: false, //default search is not working on server side datatables
        lengthMenu: [
        [ 10, 25, 50, 100, -1 ],
        [ '10 rows', '25 rows', '50 rows', '100 rows','Show all' ]
        ],
        buttons: [
        'pageLength', 'excel', 'print'
    ],//--@sorting@--
        //--@disable-sorting@--
        columns: column_data

        ,
        ajax: {
            url: '/admin/sign_ins/signin_datatable',
            data: function (d) {
                $('.element').each(function () {
                    input_values.push($(this).val());
                });
                $.each(form_element_names, function (key, value) {
                    d[value] = input_values[key]
                });
            }
        }
    });

  $('#mp').ready(function(){

/*
    try{
      var map = document.getElementById('map');

      var lp = new locationPicker(map, {
        setCurrentPosition: true, 
        lat: $('#lat').val(),
        lng: $('#lng').val()
    }, {
        zoom: 15 ,
        draggable: false
    });
  }
  catch(err){
     var map = document.getElementById('map');

     var lp = new locationPicker(map, {
        setCurrentPosition: true, 
        lat: 45.5017,
        lng: -73.5673
    }, {
        zoom: 15 
    });

 }
 */


 initialize() ; 


}) ; 


});


function initialize() {
  if(($('#lat').val() != undefined) && ($('#lng').val() != undefined))
  {
      var myLatlng = new google.maps.LatLng($('#lat').val(),$('#lng').val());
      var mapOptions = {
        zoom: 14,
        center: myLatlng
    }
    var map = new google.maps.Map(document.getElementById("map"), mapOptions);

    var marker = new google.maps.Marker({
      position: myLatlng,
      title:"Hello World!"
  });

  // To add the marker to the map, call setMap();
  marker.setMap(map);
  }
}