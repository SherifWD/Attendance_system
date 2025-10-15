$(document).ready(function(){

    try{
      var map = document.getElementById('map');

      var lp = new locationPicker(map, {
        setCurrentPosition: true, 
        lat: $('#lat').val(),
        lng: $('#lng').val()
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
