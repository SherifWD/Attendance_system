<?php 

// Route::post('login',['uses' => 'AuthController@login'] );


Route::group(['prefix' => '/'], function(){
 
Route::get('dd', 'CommonController@dd') ; 



	Route::group(['prefix' => 'requests/'], function(){

		Route::get('/', 'RequestsController@report');
		Route::post('/permission', 'RequestsController@savePermission');
		Route::post('/normal', 'RequestsController@saveNormal');
		Route::post('/emergency', 'RequestsController@saveEmergency');
		Route::post('/half_day', 'RequestsController@saveHalfDay');
		Route::post('cancel', 'RequestsController@cancelRequest'); 
		Route::post('accept', ['uses' => 'RequestsController@acceptRequest', 'middleware' => 'role:HR,Manager,Owner']);
		Route::get('inbound', ['uses' => 'RequestsController@inboundRequests', 'middleware' => 'role:HR,Manager,Owner']);

		Route::post('reject', ['uses' => 'RequestsController@reject', 'middleware' => 'role:HR,Manager,Owner']);
		Route::post('/flex_home', 'RequestsController@saveFlexHome');
	    Route::post('/exchange_home', 'RequestsController@saveExchangeHome');
	    Route::post('/edit_sign_in_out_interval', 'RequestsController@editSignoutInterval') ; 
    

	});

	Route::group(['prefix' => 'sign_in_out'], function(){


		Route::get('/history', 'SignInOutController@report'); 
		Route::post('/sign_in', 'SignInOutController@sign_in'); 
		Route::post('/sign_out', 'SignInOutController@sign_out');
		Route::post('/check_sign_in_out_status', 'SignInOutController@checkSignInOutStatus');
		Route::post('/update', ['uses' => 'SignInOutController@update', 'middleware' => 'role:HR,Manager,Owner']);
		Route::get('/no_sign_outs', ['uses' => 'SignInOutController@noSignOuts', 'middleware' => 'role:HR,Manager,Owner']);
		Route::post('/dismiss_work_from_home', 'SignInOutController@dismissWorkFromHome') ; 
		

	});

	Route::group(['prefix' => 'penalties'], function(){

		Route::get('/', 'PenaltiesController@report') ; 
		Route::get('children_penalties', ['uses' => 'PenaltiesController@childrenPenalties', 'middleware' => 'role:HR,Manager,Owner']); 


	});

	Route::group(['prefix' => 'employees'], function(){

		Route::get('/', ['uses' => 'EmployeesController@allEmployees', 'middleware' => 'role:HR,Manager,Owner']);
		Route::get('/managed', ['uses' => 'EmployeesController@managedEmployees', 'middleware' => 'role:HR,Manager,Owner']);
		Route::get('/get', ['uses' => 'EmployeesController@getEmployee', 'middleware' => 'role:HR,Manager,Owner']);
		

		
	});




	
	Route::get('profile', 'CommonController@getDataDetails');
	Route::post('upload_profile_img', 'CommonController@uploadProfileImg') ; 
	Route::post('remove_profile_img', 'CommonController@removeProfileImg') ; 
	Route::post('upload_company_logo', 'CommonController@uploadCompanyLogo') ; 
	Route::get('company_logo', 'CommonController@getCompanyLogo') ; 
	// Route::get('logout', 'AuthController@logout'); 
	Route::get('time', 'CommonController@getOfficeTime') ; 
	Route::post('remove_device_token', 'CommonController@remove_device_token') ; 
	Route::post('update_notifications', 'NotificationSettingsController@store') ; 
	Route::get('get_notifications', 'NotificationSettingsController@get') ; 



});
	
