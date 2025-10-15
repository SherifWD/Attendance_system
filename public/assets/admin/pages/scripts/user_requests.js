

    
$(document).on('click', '.delete_leave_request', function (e) {
    e.preventDefault();
    var url = $(this).data('action');
    var $tr = $(this).closest('tr');
    var data_id = $(this).attr('data-id');
    var end_date = $(this).attr('data-end-date');
    var start_date = $(this).attr('data-start-date');

    swal({
        title: 'Would you like to change the leave end date?',
        html:   '<input id="datepicker" class="form-control datePicker" /><br />'+
                '<input id="input_id" type="hidden" value="'+data_id+'" /><br />'+
                '<button type="button" class="btn btn-success" id="change">Yes, Change</button>&nbsp;&nbsp;' +
                '<button type="button" class="btn btn btn-danger" id="delete">Cancel Leave</button>&nbsp;&nbsp;' ,
        type: 'question',
        showCancelButton: false,
        showConfirmButton: false,
        closeOnEsc: true,
        onOpen: function() {
             // $('.datepicker.datepicker-dropdown.dropdown-menu.datepicker-orient-left.datepicker-orient-bottom').css({'display':'none'});
            // $("#datepicker").css('pointer-events', 'none');
        },
        showConfirmButton: false,
    }).catch(swal.noop);

    $('#datepicker').val(end_date);
    $('#datepicker').datepicker({
        format: 'yyyy-mm-dd',
        autoclose: true,
        allowInputToggle: true
    });
    $('#datepicker').blur();

    $("#change").click(function (e) {
        e.preventDefault();
        var inputValue= $('#datepicker').val();
        var inputId= $('#input_id').val();

        if (inputValue === '') {
            swal({
                title: 'Invalid leave end date',
            }).then(function () {
                $("#delete_leave_request_"+inputId).click();
                return;
            });
        } 
        else if(strtotime(inputValue) < strtotime(start_date)) {
            swal({
                title: 'Invalid leave end date, input date is before leave start date',
            }).then(function () {
                $("#delete_leave_request_"+inputId).click();
                return;
            });
        }
        else
        {
            $.ajax({
                // url: url,
                url: '/admin/reqs/cancel/'+data_id+'/'+inputValue,
                method: 'delete',
                success: function (data) {
                    if(data.status == "error")
                    swal('Error', data.msg, 'error');
                    else
                    {
                        swal('Changed!', 'Done.', 'success');
                        window.location.reload();
                    }
                },
                error: function (data) {
                    swal('Sorry!', data.responseJSON.message, 'error');
                }
            });
        }
    });

    $("#delete").click(function () {
        $.ajax({
            // url: url,
            url: '/admin/reqs/cancel/'+data_id,
            method: 'delete',
            success: function (data) {
                // table.row($tr).remove().draw();
                swal('Deleted!', 'Done.', 'success');
                window.location.reload();
            },
            error: function (data) {
                swal('Sorry!', data.responseJSON.message, 'error');
            }
        });
    });

    $("#cancel").click(function () {
        swal.close();
    });

});