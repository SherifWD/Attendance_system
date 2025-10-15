// prepare the form when the DOM is ready 

$(document).on('ready pjax:success', function () {

    $dependent_emements = $(".dependent");
    $dependent_emements.each(function() {
        $dependent_element = $(this);
        var depending_on_name = $dependent_element.attr("data-depending-on");
        var depending_on_value = $dependent_element.attr("data-depending-value");
        $depending_on_element = $("[name=" + depending_on_name + "]");
        $depending_on_element.addClass("master_dependency");
        depending_on_element_val = $depending_on_element.find('option:selected').attr('data-depend');
        if (depending_on_element_val == null || depending_on_element_val == '') {
            var depending_on_element_val = $depending_on_element.val();
        }
        var type_of_depending_on_element = $depending_on_element.prop('type');
        if (type_of_depending_on_element == 'checkbox') {
            if ($depending_on_element.is(':checked')) {
                depending_on_element_val = 1;
            } else {
                depending_on_element_val = 0;
            }
        }
        if (depending_on_value.startsWith("[") && depending_on_value.endsWith("]")) {
            var depending_on_values = depending_on_value.slice(1, -1).split(','); //get array of probable value
            validateDependentValue($dependent_element, depending_on_element_val, depending_on_values);
        } else {
            validateDependentValue($dependent_element, depending_on_element_val, depending_on_value);
        }
    });

    $(document).on('change', '.master_dependency', function() { //more helpful in dynamically created elements
        var element_name = $(this).attr("name");
        var element_value = $(this).find('option:selected').attr('data-depend'); //depending_on_element_val
        if (element_value == null || element_value == '') {
            var element_value = $(this).val(); //depending_on_element_val
        }
        var type_of_depending_on_element = $(this).prop('type');
        if (type_of_depending_on_element == 'checkbox') {
            if ($(this).is(':checked')) {
                element_value = 1;
            } else {
                element_value = 0;
            }
        }
        $dependent_element = $('*[data-depending-on="' + element_name + '"]');
        $dependent_element.each(function() {
            var showValue = $(this).attr("data-depending-value"); //get array of probable value
            if (showValue.startsWith("[") && showValue.endsWith("]")) {
                var depending_on_values = showValue.slice(1, -1).split(',');
                validateDependentValue($(this), element_value, depending_on_values);
            } else {
                validateDependentValue($(this), element_value, showValue);
            }
        });
    });
    $(document).on('change', ".master_options_dependency", function() {
        var element_depending_on_id = $(this).attr("data-depedent-menus-on-this-id");
        var element_name = $(this).attr("name");
        $dependent_element = $('*[data-depending-on="' + element_name + '"]');
        if (element_depending_on_id == "true") {
            var element_name = $(this).attr("id");
            $dependent_element = $('*[data-depending-on-id="' + element_name + '"]');
        }
        var element_value = $(this).val();
        $dependent_element.find("option").each(function() {
            var iteratingOkVal = $(this).attr("data-depending-value");
            if (iteratingOkVal && iteratingOkVal.startsWith("[") && iteratingOkVal.endsWith("]")) {
                iteratingOkVal = iteratingOkVal.slice(1, -1).split(','); //get array of probable value
            } else if (iteratingOkVal) {
                iteratingOkVal = iteratingOkVal.split(',');
            }
            if ((iteratingOkVal && $.inArray(element_value, iteratingOkVal) != -1) || iteratingOkVal == "force_show" || $(this).attr("value") == "") {
                $(this).show();
                //if this option has other select menus dependent on it  
                if ($(this).parent('select').hasClass('master_options_dependency')) {
                    $(this).parent('select').change();
                }
                if ($(this).parent('select').hasClass("select2")) {
                    $(this).removeAttr("disabled");
                    $(this).parent('select').select2();
                }
            } else {
                $(this).hide();
                //if this option has other select menus dependent on it
                if ($(this).parent('select').hasClass('master_options_dependency')) {
                    $(this).parent('select').change();
                }
                if ($(this).parent('select').hasClass("select2")) {
                    $(this).attr("disabled", "disabled");
                    $(this).parent('select').select2("val", "");
                    $(this).parent('select').select2();
                }
                $(this).parent('select').val("");
                $(this).removeAttr("selected");
            }
        });
        //Select All option
        var select_all_option = $dependent_element.data('select-all-option');
        if (select_all_option == 1) {
            $dependent_element.find("option[value='all']").remove();
            $dependent_element.append('<option value="all">All</option>');
        }
    });

    // Hidden options dependencies

    $dependent_emements = $(".options_dependent");


    $dependent_emements.each(function () {
        var depending_on_name = $(this).attr("data-depending-on");
        //var depending_on_value = $(this).attr("data-depending-value");

        $depending_on_element = $("[name=" + depending_on_name + "]");
        $depending_on_element.addClass("master_options_dependency");
        var masterValue = $depending_on_element.val();
        $dependent_emements.find("option").each(function () {
            var iteratingOkVal = $(this).attr("data-depending-value");
            var selectedValue = $(this).parent('select').val();
            if (iteratingOkVal == masterValue || iteratingOkVal == "force_show" || $(this).attr("value") == "") {
                $(this).show();
                if ($(this).parent('select').hasClass("select2")) {
                    $(this).removeAttr("disabled");
                    $(this).parent('select').select2();
                }
            } else {
                $(this).hide();
                if ($(this).parent('select').hasClass("select2")) {
                    $(this).attr("disabled", "disabled");
                    $(this).parent('select').select2();

                }
                if (selectedValue == $(this).attr("value")) {
                    $(this).parent('select').val("");
                }
            }
        });


    });



    // hide error on changing
    $("input,select").change(function () {
        $(this).removeClass("errorValidation");
        $(this).next(".error_message").hide();
    });
    $(".select2").select2({
        placeholder: "",
        allowClear: true
    });
    var options = {

        beforeSubmit: beforeSubmit, // pre-submit callback 
        success: success, // post-submit callback 
        error: error


    };
    // bind form using 'ajaxForm' 
    $('.ajax_form').ajaxForm(options);

});

function validateDependentValue($element, $depending_on_element_val, depending_on_value) {
    if (!depending_on_value.includes($depending_on_element_val)) { //In Array Dependency
        $element.find("input,select").change();
        $element.find("input,select").hide();
        $element.hide(250);
    } else {
        $element.find("input,select").show();
        $element.show(250);
    }
}

// pre-submit callback 
function beforeSubmit(formData, jqForm, options) {
    appBlockUI();
    // formData is an array; here we use $.param to convert it to a string to display it 
    // but the form plugin does this for you automatically when it submits the data 
    var queryString = $.param(formData);


    var formElement = jqForm[0];
    var pass = 1;
    $(".error_message").hide();
    for (var i = 0; i < formData.length; i++) {
        var elementName = formData[i].name.replace("[]", "");
        if (formData[i].type == "select-one") {
            $formElement = $('select[name=' + elementName + ']');
        } else {

            $formElement = $('input[name=' + elementName + ']');
        }

        $formElement.removeClass("errorValidation");

        validationRules = $formElement.attr('data-validation');
        validationName = $formElement.attr('data-name');
        var check_dependency = true;
        if ($formElement.closest('.dependent').length != 0) {
            if ($formElement.css('display').toLowerCase() == 'none') {
                check_dependency = false;
            }
        }
        if (typeof validationRules !== 'undefined' && check_dependency) {
            if (validationRules.includes("match")) {

                var split = validationRules.split(".");
                var field = split[1];
                var fieldValue = $('input[name=' + field + ']').val();
                if (formData[i].value !== fieldValue) {
                    appUnBlockUI();
                    //var $toast = toastr["error"]("Error", validationName+" is required");  
                    $formElement.addClass("errorValidation");
                    $formElement.next(".error_message").show().html(field + "s don't match");
                    pass = 0;
                }
            }
            if (formData[i].value == "Choose Time" && $formElement.hasClass("timepicker")) {
                appUnBlockUI();
                //var $toast = toastr["error"]("Error", " Invalid Email");
                $formElement.addClass("errorValidation");
                $formElement.next(".error_message").show().html("Invalid Time");
                pass = 0;
            }

            if (!validateEmail(formData[i].value) && validationRules.includes("email")) {
                appUnBlockUI();
                //var $toast = toastr["error"]("Error", " Invalid Email");
                $formElement.addClass("errorValidation");
                $formElement.next(".error_message").show().html("Invalid Email");
                pass = 0;
            }

            if (isNaN(formData[i].value) && validationRules.includes("number")) {
                appUnBlockUI();
                //var $toast = toastr["error"]("Error", validationName+" must be a number");
                $formElement.addClass("errorValidation");
                $formElement.next(".error_message").show().html(validationName + " must be a number");
                pass = 0;
            }
            if (formData[i].value == "" && validationRules.includes("required")) {
                appUnBlockUI();
                //var $toast = toastr["error"]("Error", validationName+" is required");  
                $formElement.addClass("errorValidation");
                $formElement.next(".error_message").show().html(validationName + " is required");
                pass = 0;
            }


        }
    }
    if (pass == 1) {
        return true;
    } else {

        return false;
    }
}

// post-submit callback 
function success(responseText, statusText, xhr, $form) {
    appUnBlockUI();
    var response = responseText;
    var toast_status = true;
    if(response.action_chain){
           var actions = response.action_chain.split(",");
           actions.forEach(function(action){
               action_name = action.split(":")[0];
               // run javascript function
               if(action_name == "Run function"){
                   function_name = action.split(":")[1];
                   window[function_name](response.parameters);
                
               }
               // Animate to div
               if(action_name == "Anchor"){
                   anchor_to = action.split(":")[1];
                   $('html, body').animate({
                       scrollTop: $(anchor_to).offset().top - 100
                   }, 500);
               }

               if(action_name == "Toaster")
               {
                 toast_status = action.split(":")[1];
               }
           })
       }
    if (response.status == "error") {
        if(toast_status == true){
            var $toast = toastr["error"](response.msg, "Sorry");
        }
        
    } else {
        if(toast_status == true){
        var $toast = toastr["success"](response.msg, "Success");
    }
        if (response.page == "none") {
            $(".resetForm").click();
        } else {
           pjaxPage(response.page);
        }
    }
}

function error(responseText, statusText, xhr, $form) {
    appUnBlockUI();
    var $toast = toastr["error"](responseText, statusText);

}


function validateEmail(email) {
    var re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
    return re.test(email);
}
