function confirmSuspension(data)
{
    swal({
    title: 'Warning',
    text: 'The employee was attended at this period, this action will delete sign in records of these dates. \n\n Once deleted, you will NOT be able to recover this action!',
    type: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Ok, proceed!',
    cancelButtonText: 'No, cancel!',
    confirmButtonClass: 'btn btn-danger',
    cancelButtonClass: 'btn btn-info',
    buttonsStyling: true
    }).then(function () {
        swal({
          title: "Confirm!",
          text: "Enter your password to confirm deleting sign in records:",
          input: "password",
          showCancelButton: true,
          closeOnConfirm: true,
          animation: "slide-from-top",
          inputPlaceholder: "password"
        }).then(function (inputValue) {
            $.ajax({
                    url: '/admin/suspension/deleteConflictSignInOut',
                    method: 'post',
                    data: {
                        id: data[0],
                        suspend_from: data[1],
                        suspend_to: data[2],
                        emp_id: data[3],
                        password:inputValue
                    },
                    success: function (data) {
                        var response = data;

                        if (response.status == "error")
                        {
                            var $toast = toastr["error"](response.msg, "Sorry");
                        }
                        else 
                        {
                            var $toast = toastr["success"](response.msg, "Success");
                            location.href = response.page
                        }
                    },
                    error: function (data) {
                        var $toast = toastr["error"](response.msg, "Sorry");
                    }
                });
            }).catch(swal.noop);
    }).catch(swal.noop);
}

/*

.then(function () {
    $.ajax({
            url: '/admin/suspension/deleteConflictSignInOut',
            method: 'post',
            data: {
                id: data[0],
                suspend_from: data[1],
                suspend_to: data[2],
                emp_id: data[3],
            },
            success: function (data) {
                var response = data;

                if (response.status == "error")
                {
                    var $toast = toastr["error"](response.msg, "Sorry");
                }
                else 
                {
                    var $toast = toastr["success"](response.msg, "Success");
                    location.href = response.page
                }
            },
            error: function (data) {
                var $toast = toastr["error"](response.msg, "Sorry");
            }
        });
    }).catch(swal.noop);*/

    // e.preventDefault();
    // var url = $(this).data('action');
    // var $tr = $(this).closest('tr');
    // swal({
    //     title: 'Are you sure?',
    //     text: "You won't be able to revert this!",
    //     type: 'warning',
    //     showCancelButton: true,
    //     confirmButtonColor: '#3085d6',
    //     cancelButtonColor: '#d33',
    //     confirmButtonText: 'Yes!',
    //     cancelButtonText: 'No, cancel!',
    //     confirmButtonClass: 'btn btn-danger',
    //     cancelButtonClass: 'btn btn-info',
    //     buttonsStyling: false
    // }).then(function () {
    //     $.ajax({
    //         url: url,
    //         method: 'delete',
    //         success: function (data) {
    //             table.row($tr).remove().draw();
    //             swal(
    //                 'Deleted!',
    //                 'Done.',
    //                 'success'
    //             )
    //         },
    //         error: function (data) {
    //             swal(
    //                 'Sorry!',
    //                 'There was an error',
    //                 'error'
    //             )
    //         }
    //     });

    // }, function (dismiss) {
    //     // dismiss can be 'cancel', 'overlay',
    //     // 'close', and 'timer'

    // })


$(document).on("click", "#delete_suspension", function(e){
    e.preventDefault();
    var url = $(this).attr('data-action');
    var $tr = $(this).closest('tr');
    var suspend_id = $(this).attr('data-id');

    $.ajax({
            url: "/admin/suspension/checkBeforeDelete",
            method : "POST",
            data: {
                id: suspend_id,
            },
            success : function(result) {
                //if there are penalties will added
                if(result.status == 'confirm')
                {
                    // swal({
                    //     title: result.msg,
                    //     type: "warning",
                    //     showCancelButton: true,
                    //     confirmButtonColor: "#DD6B55",
                    //     confirmButtonText: "Yes, delete!",
                    //     closeOnConfirm: false
                    // }, function (isConfirm) {
                    //     if (!isConfirm) 
                    //     { 
                    //         // window.location.reload();
                    //         return;
                    //     }
                    //     $.ajax({
                    //         url: url,
                    //         type: "DELETE",
                    //         // dataType : "json",
                    //         // data : data,
                    //         // dataType: "html",
                    //         success: function(res)
                    //         { 
                                
                    //         },
                    //         error: function (xhr, ajaxOptions, thrownError) {
                    //             swal("Error deleting!", "Please try again", "error");
                    //             window.location.reload();
                    //         }
                    //     });
                    // });
                    swal({
                        title: 'Warning',
                        text: 'This action will result in penalties in the employee attendance records on the suspended days',
                        type: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Ok, proceed!',
                        cancelButtonText: 'No, cancel!',
                        confirmButtonClass: 'btn btn-danger',
                        cancelButtonClass: 'btn btn-info',
                        buttonsStyling: true
                        }).then(function () {
                            swal({
                              title: "Confirm!",
                              text: "Enter your password to confirm deleting sign in records:",
                              input: "password",
                              showCancelButton: true,
                              closeOnConfirm: true,
                              animation: "slide-from-top",
                              inputPlaceholder: "password"
                            }).then(function (inputValue) {
                                $.ajax({
                                        url: '/admin/suspension/addPenaltiesInDeletedDays',
                                        method: 'post',
                                        data: {
                                            id: suspend_id,
                                            password:inputValue
                                        },
                                        success: function (data) {
                                            var response = data;

                                            if (response.status == "error")
                                            {
                                                var $toast = toastr["error"](response.msg, "Sorry");
                                            }
                                            else 
                                            {
                                                $.ajax({
                                                    url: url,
                                                    method: 'delete',
                                                    success: function (data) {
                                                        table.row($tr).remove().draw();
                                                        swal(
                                                            'Deleted!',
                                                            'Done.',
                                                            'success'
                                                        )
                                                    },
                                                    error: function (data) {
                                                        swal(
                                                            'Sorry!',
                                                            'There was an error',
                                                            'error'
                                                        )
                                                    }
                                                });
                                            }
                                        },
                                        error: function (data) {
                                            var $toast = toastr["error"](response.msg, "Sorry");
                                        }
                                    });
                                }).catch(swal.noop);
                        }).catch(swal.noop);

                }
                //there are no penalties will added
                else if(result.status == 'confirmed')
                {
                    swal({
                        title: 'Are you sure?',
                        text: "You won't be able to revert this!",
                        type: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes!',
                        cancelButtonText: 'No, cancel!',
                        confirmButtonClass: 'btn btn-danger',
                        cancelButtonClass: 'btn btn-info',
                        buttonsStyling: false
                    }).then(function () {
                        $.ajax({
                            url: url,
                            method: 'delete',
                            success: function (data) {
                                table.row($tr).remove().draw();
                                swal(
                                    'Deleted!',
                                    'Done.',
                                    'success'
                                )
                            },
                            error: function (data) {
                                swal(
                                    'Sorry!',
                                    'There was an error',
                                    'error'
                                )
                            }
                        });

                    }, function (dismiss) {
                        // dismiss can be 'cancel', 'overlay',
                        // 'close', and 'timer'

                    });
                }

            }
        });
});


        
