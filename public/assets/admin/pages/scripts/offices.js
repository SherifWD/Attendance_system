
$(document).on('ready pjax:success', function () {
    currTimeZone = $('#time_zone1').val();
    $('#time_zone').val(currTimeZone);

 setTimeout(function(){
 	initTags()  ;

 }, 0);

   	// initTags()  ;
    
});

$(document).on('ready', function(){

}) ; 

$(document).load(function(){

	// initTags () ; 
}) ; 

function initTags(){

$("#ip-addresses").select2({
    tags: true,
    
}) ;

$("#locations").select2({
    tags: true,
    
}) ;

$(document).on('click', '#show-modal', function(){
	
	$('#t-modal').modal({
		backdrop: 'static',
	    keyboard: false
	}) ;
}) ; 

$('#save-location').on('click', function(){

	$.ajax({

		url: '/admin/locations/ajax-save',
		method: 'POST',
		data: {
			office_id: $('#office_id').val(),
			company_id: $('#company_id').val(),
			name: $('#location-name').val() ,
			address: $('#location-address').val() ,
			lng: $('#lng').val() ,
			lat: $('#lat').val() ,
			max_distance: $('#max_distance').val() 

		},
		success:function(data){

			if(data.status == 'success'){
				console.log('success') ; 
				$('#t-modal').modal('toggle') ;
				$('#locations').append("<option selected value='"+data.data.id+"'>"+data.data.name+"</option>") ; 
				$("#locations").select2("destroy").select2();
			}

			else {
				console.log('failed') ;
			}
		}
	}) ; 
}) ; 

}

$(document).ready(function(){

    try{
      var map = document.getElementById('map');

      var lp = new locationPicker(map, {
        setCurrentPosition: true, 
        lat: 45.5017,
        lng: -73.5673
    }, {
        zoom: 15 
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





 google.maps.event.addListener(lp.map, 'idle', function (event) {

    var location = lp.getMarkerPosition();

    $('#lng').val(location.lng) ; 
    $('#lat').val(location.lat) ; 

});
});
