
$(document).on('change', '#remote_sign_in',function(){
	if(!$('#remote_sign_in').is(':checked')){
		$('.remote_sign_in_options').show() ;

		$('#sign_in_from_office_ips').val('0') ;
		$('#sign_in_from_office_ips').prop('checked', false) ;

		$('#sign_in_from_office_geolocation').val('0') ;
		$('#sign_in_from_office_geolocation').prop('checked', false) ;
		
		$('#allow_locations_custom_override').val('0') ;
		$('#allow_locations_custom_override').prop('checked', false) ;
		

	}
	else {

		$('.remote_sign_in_options').hide() ;

		$('#sign_in_from_office_ips').val('0') ;
		$('#sign_in_from_office_ips').prop('checked', false) ;

		$('#sign_in_from_office_geolocation').val('0') ;
		$('#sign_in_from_office_geolocation').prop('checked', false) ;
		
		$('#allow_locations_custom_override').val('0') ;
		$('#allow_locations_custom_override').prop('checked', false) ;

	}



}) ; 

$(document).on('change', '.checkbox-remote', function(){

	if($(this).is(':checked')){
			$(this).val('1') ;
			console.log('1') ;  
	}
	else{ 
			$(this).val('0') ; 
			console.log('0') ; 
	}
	
})

$(document).on('change', '#sign_in_from_office_geolocation', function(){


	if($(this).is(':checked')){
			$('#allow_locations_custom_override').prop('checked', false)  ;
			$('#allowoverride').show() ;
			// $(this).val('1') ;
			// console.log('1') ;  
	}
	else{ 
			$('#allow_locations_custom_override').prop('checked', false);
			$('#allowoverride').hide() ;
			// $(this).val('0') ; 
			// console.log('0') ; 
	}
	
})