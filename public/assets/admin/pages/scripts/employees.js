$(document).on('ready pjax:success', function () {
    $eventSelect = $(".copied_managers");
    $("select[name=manager_id]").change(function () {

        $(".copied_managers > option").each(function () {
            $(this).removeAttr("disabled");
        });
        SelectedId = $(this).val();
        
        $(".copied_managers option[value='" + SelectedId + "']").attr("disabled", "disabled");
        $('.copied_managers').select2();

        

    });
    $(".copied_managers").change(function () { 
        $("select[name=manager_id] > option").each(function () {
            $(this).removeAttr("disabled");
        });
        SelectedId = $(this).val();
        if(SelectedId != null){
            for (i = 0; i < SelectedId.length; i++) {

                $("select[name=manager_id] option[value='" + SelectedId[i] + "']").attr("disabled", "disabled");
            }
        }
        
        

        
        
    });
    $(document).on('change','select[name=year]',function(){
        var value = $(this).val();
        var url = window.location.href.split("/");
        var id = url[url.length - 2];
        $.ajax({
           url: '/admin/employees/getEmployeeRemainingNormalAndEmergencyLeaves',
           method: 'post',
           data: {id:id,year:value},
           success: function(data)
           {
            $('.normal_leaves').html(data.remaining_normal_leaves);
            $('.emergency_leaves').html(data.remaining_emergency_leaves);
            $('.total_normal_leaves').html(data.total_normal_leave_quanitiy==null?0:data.total_normal_leave_quanitiy);
            $('.total_salary').html(data.total_salary_quanitiy==null?0:data.total_salary_quanitiy);
            $('.penalties').find('tbody').empty();
            $.each(data.penalties, function(index, item) {
                var clone = $('.hidden').find('.penalty_row').clone();
                clone.find('.date').html(item.date);
                clone.find('.deducted_days').html(item.quantity);
                clone.find('.deducted_from').html(item.deducted_from);
                clone.find('.penalty_type').html(item.penalty_reason);
                $('.penalties').append(clone);
            });
           },
           error: function()
           {
            swal('error','error','error');
           }
        })
    })
    SelectedId = $("select[name=manager_id]").val();
    $(".copied_managers option[value='" + SelectedId + "']").attr("disabled", "disabled");
    $('.copied_managers').select2();
    
    SelectedIdx = $(".copied_managers").val();
        if(SelectedIdx != null){
            for (i = 0; i < SelectedIdx.length; i++) {

                $("select[name=manager_id] option[value='" + SelectedIdx[i] + "']").attr("disabled", "disabled");
            }
        }

});

////////////////////////Suspension Message/////////////////////////////
  
$(document).on('click','.suspension, .activation',function(){ 

    var url = $(this).attr('data-action');
                    // alert(url);

    $.ajax({
        url: url,
        method: 'get',
        success: function (data) {

            var response = data;

                if (response.status == "error") {
                    var $toast = toastr["error"](response.msg, "Sorry");
                } else {

                    var $toast = toastr["success"](response.msg, "Success");
                    location.reload();
                }
        },
        error: function (data) {
            var $toast = toastr["error"](response.msg, "Sorry");
        }
    });


});
