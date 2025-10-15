$(document).ready(function() {
	
	//define datatable  
	$('#datatable').DataTable( {
    	
    	//define export to excell and print buttons
    	dom: 'Blfrtip',
        buttons: ['excel', 'print'],

        //sort data by date descending
        "order": [[ 0, "desc" ]]
    } );

	//make buttons visible
    $(".dt-buttons").css({ 'display' : 'block' });
    $(".dt-buttons").css({ 'float' : 'left' });
    $(".dt-buttons").css({ 'margin-top' : '-40px' });
} );