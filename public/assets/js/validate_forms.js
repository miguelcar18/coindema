var T = window.Lang || { validation: {}, messages: {}, pickadate: {} };

/********
    
$('#username').blur(function(){
    $('#Info').html('<img src="loader.gif" alt="" />').fadeOut(1000);
    var username = $(this).val();        
    var dataString = 'username='+username;
    $.ajax({
        type: "POST",
        url: "check_username_availablity.php",
        data: dataString,
        success: function(data) {
            $('#Info').fadeIn(1000).html(data);
        }
    });
});              

********/


function errorPlacement(error, element){
    if (element.parents('div').hasClass("checker") || element.parents('div').hasClass("choice") || element.parent().hasClass('bootstrap-switch-container') ) {
        if(element.parents('label').hasClass('checkbox-inline') || element.parents('label').hasClass('radio-inline')) {
            error.appendTo( element.parent().parent().parent().parent() );
        }
         else {
            error.appendTo( element.parent().parent().parent().parent().parent() );
        }
    }
    else if (element.parents('div').hasClass('checkbox') || element.parents('div').hasClass('radio')) {
        error.appendTo( element.parent().parent().parent() );
    }
    else if (element.parents('div').hasClass('has-feedback') || element.hasClass('select2-hidden-accessible')) {
        error.appendTo( element.parent() );
    }
    else if (element.parents('label').hasClass('checkbox-inline') || element.parents('label').hasClass('radio-inline')) {
        error.appendTo( element.parent().parent() );
    }

    // Input group, styled file input
    else if (element.parent().hasClass('uploader') || element.parents().hasClass('input-group')) {
        error.appendTo( element.parent().parent() );
    }
    else {
        error.insertAfter(element);
    }
}

function mensajeExito(textoMensaje){
    var alertMessage = '<div class="alert bg-success alert-styled-left">';
    alertMessage+='<button type="button" class="close" data-dismiss="alert"><span>×</span><span class="sr-only">' + T.messages.close + '</span></button>';
    alertMessage+='<span class="text-bold">' + T.messages.success + ' </span> '+textoMensaje;
    alertMessage+='</div>';
    return alertMessage;
}

function mensajeError(textoMensaje){
    var mensaje = '<div class="alert bg-danger-400 alert-styled-left">';
    mensaje+='<button type="button" class="close" data-dismiss="alert"><span>×</span><span class="sr-only">' + T.messages.close + '</span></button>';
    mensaje+='<span class="text-bold">' + T.messages.error + ' </span> '+textoMensaje;
    mensaje+='</div>';
    return mensaje;
}

$(function() {
	// Style checkboxes and radios
	$('.styled').uniform();

    // Formulario comunicaciones
    $('.pickadate-comunicacion').pickadate({
        labelMonthNext: T.pickadate.month_next,
        labelMonthPrev: T.pickadate.month_prev,
        labelMonthSelect: T.pickadate.month_select,
        labelYearSelect: T.pickadate.year_select,
        monthsFull: T.pickadate.months_full,
        weekdaysShort: T.pickadate.weekdays_short,
        format: 'dd/mm/yyyy',
        today: T.pickadate.today,
        clear: T.pickadate.clear,
        formatSubmit: 'yyyy-mm-dd',
        selectMonths: true,
        selectYears: true
    });

    $(".switch").bootstrapSwitch();

    $('div#respuesta').fadeOut(10000);

    /******* Editar Usuario *******/
    $("#editUserForm").validate({
        rules: {
            name: {
                required: true
            },
            email: {
                required: true,
                email: true
            },
            username: {
                required: true
            },
            rol: {
                required: true
            }
        },
        messages: {
            name: T.validation.name_required,
            email: {
                required: T.validation.email_required,
                email: T.validation.email_invalid
            },
            username: T.validation.username_required,
            rol: T.validation.role_required
        },
        ignore: 'input[type=hidden], .select2-search__field',
        errorClass: 'validation-error-label',
        successClass: 'validation-valid-label',
        validClass: "validation-valid-label",
        highlight: function(element, errorClass) { $(element).removeClass(errorClass); },
        unhighlight: function(element, errorClass) { $(element).removeClass(errorClass); },
        errorPlacement: function (error, element){ errorPlacement(error, element); },
        success: function(label) { label.addClass("validation-valid-label").text(T.validation.valid) }
    });

    /******* Agregar Usuario *******/
    $("#addUserForm").validate({
        rules: {
            name: {
                required: true
            },
            email: {
                required: true,
                email: true
            },
            username: {
                required: true
            },
            rol: {
                required: true
            },
            password: {
                required: true,
                minlength: 4
            },
            password_confirmation: {
                required: true,
                equalTo: "#password"
            }
        },
        messages: {
            name: T.validation.name_required,
            email: {
                required: T.validation.email_required,
                email: T.validation.email_invalid
            },
            username: T.validation.username_required,
            rol: T.validation.role_required,
            password: T.validation.password_required,
            password_confirmation: {
                required: T.validation.password_confirmation_required,
                equalTo: T.validation.passwords_mismatch
            }
        },
        submitHandler: function () {
            var accion = '';
            var cargando = '<img src="../assets/images/loader.gif" />';
            var token = $("input[name=_token]").val();
            var formData = new FormData($("form#addUserForm")[0]);
            $.ajax({
                url:  $("form#addUserForm").attr('action'),
                type: $("form#addUserForm").attr('method'),
                headers: {'X-CSRF-TOKEN' : token},
                data: formData,
                processData: false,
                contentType: false,
                beforeSend:function(){
                    $('div#respuesta').css('display', 'block');
                    $('div#respuesta').html(cargando);
                    $('.btn-primary').attr('disabled', true);
                },
                success:function(respuesta){
                    $('div#respuesta').empty();
                    if(respuesta.message == "error")
                    {
                        var mensaje = mensajeError(T.messages.error_enter_data);
                        $('div#respuesta').fadeOut(10000).html(mensaje);
                        $('.btn-primary').attr('disabled', false);
                    }
                    else if(respuesta.message == "correcto")
                    {
                        var alertMessage = mensajeExito(T.messages.user_created);
                        $('#respuesta').html(alertMessage);
                        $('div#respuesta').fadeIn();
                        $('#addUserForm').reset();
                        $('.validation-error-label').remove();
                        $("#file").val("");
                        $('.btn-primary').attr('disabled', false);
                        $('div#respuesta').fadeOut(10000);
                    }
                }
            })  
            return false;
        },
        ignore: 'input[type=hidden], .select2-search__field',
        errorClass: 'validation-error-label',
        successClass: 'validation-valid-label',
        validClass: "validation-valid-label",
        highlight: function(element, errorClass) { $(element).removeClass(errorClass); },
        unhighlight: function(element, errorClass) { $(element).removeClass(errorClass); },
        errorPlacement: function (error, element){ errorPlacement(error, element); },
        success: function(label) { label.addClass("validation-valid-label").text(T.validation.valid) }
    });

    /******* Cambiar contraseña *******/
    $("#passwordForm").validate({
        rules: {
            password_actual: {
                required: true,
                minlength: 4
            },
            password: {
                required: true,
                minlength: 4
            },
            password_confirmation: {
                required: true,
                equalTo: "#password"
            }
        },
        messages: {
            password_actual: {
                required: T.validation.current_password_required,
                minlength: T.validation.min_length
            },
            password: {
                required: T.validation.new_password_required,
                minlength: T.validation.min_length
            },
            password_confirmation: {
                required: T.validation.confirm_new_password_required,
                equalTo: T.validation.passwords_mismatch
            }
        },
        submitHandler: function () {
            var accion = '';
            var cargando = '<img src="../assets/images/loader.gif" />';
            var token = $("input[name=_token]").val();
            var formData = new FormData($("form#passwordForm")[0]);

            $.ajax({
                url:  $("form#passwordForm").attr('action'),
                type: $("form#passwordForm").attr('method'),
                headers: {'X-CSRF-TOKEN' : token},
                data: formData,
                processData: false,
                contentType: false,
                beforeSend:function(){
                    $('div#respuesta').css('display', 'block');
                    $('.btn-info').attr('disabled', true);
                },
                success:function(respuesta){
                    $('#respuesta').empty();
                    if(respuesta.message == "correcto")
                    {
                        var alertMessage = mensajeExito(T.messages.password_changed);
                        $('#respuesta').html(alertMessage);
                        $('div#respuesta').fadeIn();
                        $('#passwordForm').reset();
                        $('.validation-error-label').remove();
                        $('.btn-info').attr('disabled', false);
                        $('div#respuesta').fadeOut(10000);
                    }
                    else if(respuesta.message == "error")
                    {
                        var alertMessageError = mensajeError(T.messages.current_password_incorrect);
                        $('#respuesta').html(alertMessageError);
                        $('div#respuesta').fadeIn();
                        $('.btn-info').attr('disabled', false);
                        $('#password_actual').focus();
                        $('div#respuesta').fadeOut(10000);
                    }
                }
            })
            return false;
        },
        ignore: 'input[type=hidden], .select2-search__field',
        errorClass: 'validation-error-label',
        successClass: 'validation-valid-label',
        validClass: "validation-valid-label",
        highlight: function(element, errorClass) { $(element).removeClass(errorClass); },
        unhighlight: function(element, errorClass) { $(element).removeClass(errorClass); },
        errorPlacement: function (error, element){ errorPlacement(error, element); },
        success: function(label) { label.addClass("validation-valid-label").text(T.validation.valid) }
    });

    /******* Formulario vehiculo ******/
    $("#vehiculoForm").validate({
        rules: {
            unit: {
                required: true
            },
            brand: {
                required: true
            },
            model: {
                required: true
            },
            plate: {
                required: true
            },
            serial: {
                required: true
            },
            body: {
                required: true
            },
            engine_serial: {
                required: true
            },
            color: {
                required: true
            },
            department_id: {
                required: true
            },
            status: {
                required: true
            }
        },
        messages: {
            unit: {
                required: T.validation.unit_required
            },
            brand: {
                required: T.validation.brand_required
            },
            model: {
                required: T.validation.model_required
            },
            plate: {
                required: T.validation.plate_required
            },
            serial: {
                required: T.validation.serial_required
            },
            body: {
                required: T.validation.body_required
            },
            engine_serial: {
                required: T.validation.engine_serial_required
            },
            color: {
                required: T.validation.color_required
            },
            department_id: {
                required: T.validation.department_required
            },
            status: {
                required: T.validation.condition_required
            }
        },
        submitHandler: function () {
            var accion = '';
            var cargando = '';
            if($("button#submit").attr('data') == 1)
            {
                accion = T.messages.action_added;
                cargando = '<img src="../assets/images/loader.gif" />';
            }
            else if($("button#submit").attr('data') == 0)
            {
                accion = T.messages.action_updated;
                cargando = '<img src="../../assets/images/loader.gif" />';
            }
            var token = $("input[name=_token]").val();
            var formData = new FormData($("form#vehiculoForm")[0]);
            $.ajax({
                url:  $("form#vehiculoForm").attr('action'),
                type: $("form#vehiculoForm").attr('method'),
                headers: {'X-CSRF-TOKEN' : token},
                data: formData,
                processData: false,
                contentType: false,
                beforeSend:function(){
                    $('div#respuesta').css('display', 'block');
                    $('div#respuesta').html(cargando);
                    $('.btn-primary').attr('disabled', true);
                },
                success:function(respuesta){
                    var alertMessage = mensajeExito(T.messages.vehicle_success.replace(':action', accion));
                    $('#respuesta').html(alertMessage);
                    $('div#respuesta').fadeIn();
                    if($("button#submit").attr('data') == 1)
                    {
                        $('#vehiculoForm').reset();
                        $('.validation-error-label').remove();
                    }
                    $('.btn-primary').attr('disabled', false);
                    $('div#respuesta').fadeOut(10000);
                }
            })  
            return false;
        },
        ignore: 'input[type=hidden], .select2-search__field',
        errorClass: 'validation-error-label',
        successClass: 'validation-valid-label',
        validClass: "validation-valid-label",
        highlight: function(element, errorClass) { $(element).removeClass(errorClass); },
        unhighlight: function(element, errorClass) { $(element).removeClass(errorClass); },
        errorPlacement: function (error, element){ errorPlacement(error, element); },
        success: function(label) { label.addClass("validation-valid-label").text(T.validation.valid) }
    });

    /******* Formulario inventario ******/
    $("#inventarioForm").validate({
        rules: {
            product: {
                required: true
            },
            model: {
                required: true
            },
            brand: {
                required: true
            },
            quantity: {
                required: true,
                number: true,
                min: 1
            },
            serial: {
                required: true
            },
            department_id: {
                required: true
            }
        },
        messages: {
            product: {
                required: T.validation.product_required
            },
            model: {
                required: T.validation.model_required
            },
            brand: {
                required: T.validation.brand_required
            },
            quantity: {
                required: T.validation.quantity_required, 
                number: T.validation.quantity_numeric,
                min: T.validation.quantity_min
            },
            serial: {
                required: T.validation.serial_required
            },
            department_id: {
                required: T.validation.department_required
            }
        },
        submitHandler: function () {
            var accion = '';
            var cargando = '';
            if($("button#submit").attr('data') == 1)
            {
                accion = T.messages.action_added;
                cargando = '<img src="../assets/images/loader.gif" />';
            }
            else if($("button#submit").attr('data') == 0)
            {
                accion = T.messages.action_updated;
                cargando = '<img src="../../assets/images/loader.gif" />';
            }
            var token = $("input[name=_token]").val();
            var formData = new FormData($("form#inventarioForm")[0]);
            $.ajax({
                url:  $("form#inventarioForm").attr('action'),
                type: $("form#inventarioForm").attr('method'),
                headers: {'X-CSRF-TOKEN' : token},
                data: formData,
                processData: false,
                contentType: false,
                beforeSend:function(){
                    $('div#respuesta').css('display', 'block');
                    $('div#respuesta').html(cargando);
                    $('.btn-primary').attr('disabled', true);
                },
                success:function(respuesta){
                    var alertMessage = mensajeExito(T.messages.inventory_success.replace(':action', accion));
                    $('#respuesta').html(alertMessage);
                    $('div#respuesta').fadeIn();
                    if($("button#submit").attr('data') == 1)
                    {
                        $('#inventarioForm').reset();
                        $('.validation-error-label').remove();
                    }
                    $('.btn-primary').attr('disabled', false);
                    $('div#respuesta').fadeOut(10000);
                }
            })  
            return false;
        },
        ignore: 'input[type=hidden], .select2-search__field',
        errorClass: 'validation-error-label',
        successClass: 'validation-valid-label',
        validClass: "validation-valid-label",
        highlight: function(element, errorClass) { $(element).removeClass(errorClass); },
        unhighlight: function(element, errorClass) { $(element).removeClass(errorClass); },
        errorPlacement: function (error, element){ errorPlacement(error, element); },
        success: function(label) { label.addClass("validation-valid-label").text(T.validation.valid) }
    });

    /******* Formulario departamentos */
    $("#departamentoForm").validate({
        rules: {
            name: {
                required: true
            }
        },
        messages: {
            name: {
                required: T.validation.name_field_required
            }
        },
        submitHandler: function () {
            var accion = '';
            var cargando = '';
            if($("button#submit").attr('data') == 1)
            {
                accion = T.messages.action_added;
                cargando = '<img src="../assets/images/loader.gif" />';
            }
            else if($("button#submit").attr('data') == 0)
            {
                accion = T.messages.action_updated;
                cargando = '<img src="../../assets/images/loader.gif" />';
            }
            var token = $("input[name=_token]").val();
            var formData = new FormData($("form#departamentoForm")[0]);
            $.ajax({
                url:  $("form#departamentoForm").attr('action'),
                type: $("form#departamentoForm").attr('method'),
                headers: {'X-CSRF-TOKEN' : token},
                data: formData,
                processData: false,
                contentType: false,
                beforeSend:function(){
                    $('div#respuesta').css('display', 'block');
                    $('div#respuesta').html(cargando);
                    $('.btn-primary').attr('disabled', true);
                },
                success:function(respuesta){
                    var alertMessage = mensajeExito(T.messages.department_success.replace(':action', accion));
                    $('#respuesta').html(alertMessage);
                    $('div#respuesta').fadeIn();
                    if($("button#submit").attr('data') == 1)
                    {
                        $('#departamentoForm').reset();
                        $('.validation-error-label').remove();
                    }
                    $('.btn-primary').attr('disabled', false);
                    $('div#respuesta').fadeOut(10000);
                }
            })  
            return false;
        },
        ignore: 'input[type=hidden], .select2-search__field',
        errorClass: 'validation-error-label',
        successClass: 'validation-valid-label',
        validClass: "validation-valid-label",
        highlight: function(element, errorClass) { $(element).removeClass(errorClass); },
        unhighlight: function(element, errorClass) { $(element).removeClass(errorClass); },
        errorPlacement: function (error, element){ errorPlacement(error, element); },
        success: function(label) { label.addClass("validation-valid-label").text(T.validation.valid) }
    });

    /******* Formulario comunicaciones */
    $("#comunicacionForm").validate({
        rules: {
            order: {
                required: true
            },
            office_number: {
                required: true
            },
            date: {
                required: true
            },
            from: {
                required: true
            },
            to: {
                required: true
            },
            subject: {
                required: true
            }
        },
        messages: {
            order: {
                required: T.validation.order_required
            },
            office_number: {
                required: T.validation.office_number_required
            },
            date: {
                required: T.validation.date_required
            },
            from: {
                required: T.validation.sender_required
            },
            to: {
                required: T.validation.recipient_required
            },
            subject: {
                required: T.validation.subject_required
            }
        },
        submitHandler: function () {
            var accion = '';
            var cargando = '';
            if($("button#submit").attr('data') == 1)
            {
                accion = T.messages.action_added_f;
                cargando = '<img src="../assets/images/loader.gif" />';
            }
            else if($("button#submit").attr('data') == 0)
            {
                accion = T.messages.action_updated_f;
                cargando = '<img src="../../assets/images/loader.gif" />';
            }
            var token = $("input[name=_token]").val();
            var formData = new FormData($("form#comunicacionForm")[0]);
            $.ajax({
                url:  $("form#comunicacionForm").attr('action'),
                type: $("form#comunicacionForm").attr('method'),
                headers: {'X-CSRF-TOKEN' : token},
                data: formData,
                processData: false,
                contentType: false,
                beforeSend:function(){
                    $('div#respuesta').css('display', 'block');
                    $('div#respuesta').html(cargando);
                    $('.btn-primary').attr('disabled', true);
                },
                success:function(respuesta){
                    var alertMessage = mensajeExito(T.messages.communication_success.replace(':action', accion));
                    $('#respuesta').html(alertMessage);
                    $('div#respuesta').fadeIn();
                    if($("button#submit").attr('data') == 1)
                    {
                        $('#comunicacionForm').reset();
                        $('.validation-error-label').remove();
                    }
                    $('.btn-primary').attr('disabled', false);
                    $('div#respuesta').fadeOut(10000);
                }
            })  
            return false;
        },
        ignore: 'input[type=hidden], .select2-search__field',
        errorClass: 'validation-error-label',
        successClass: 'validation-valid-label',
        validClass: "validation-valid-label",
        highlight: function(element, errorClass) { $(element).removeClass(errorClass); },
        unhighlight: function(element, errorClass) { $(element).removeClass(errorClass); },
        errorPlacement: function (error, element){ errorPlacement(error, element); },
        success: function(label) { label.addClass("validation-valid-label").text(T.validation.valid) }
    });

    /******* Formulario permisos */
    $("#permissionForm").validate({
        rules: {
            id_card: {
                required: true,
                number: true
            },
            name: {
                required: true
            },
            position: {
                required: true
            },
            staff_type: {
                required: true
            },
            assigned_to: {
                required: true
            },
            permission_type: {
                required: true
            },
            duration: {
                required: true
            },
            since: {
                required: true
            },
            until: {
                required: true
            }
        },
        messages: {
            id_card: {
                required: T.validation.id_card_required,
                number: T.validation.id_card_numeric
            },
            name: {
                required: T.validation.name_field_required
            },
            position: {
                required: T.validation.position_required
            },
            staff_type: {
                required: T.validation.staff_type_required
            },
            assigned_to: {
                required: T.validation.assigned_to_required
            },
            permission_type: {
                required: T.validation.permission_type_required
            },
            duration: {
                required: T.validation.duration_required
            },
            since: {
                required: T.validation.start_date_required
            },
            until: {
                required: T.validation.end_date_required
            }
        },
        submitHandler: function () {
            var accion = '';
            var cargando = '';
            if($("button#submit").attr('data') == 1)
            {
                accion = T.messages.action_added;
                cargando = '<img src="../assets/images/loader.gif" />';
            }
            else if($("button#submit").attr('data') == 0)
            {
                accion = T.messages.action_updated;
                cargando = '<img src="../../assets/images/loader.gif" />';
            }
            var token = $("input[name=_token]").val();
            var formData = new FormData($("form#permissionForm")[0]);
            $.ajax({
                url:  $("form#permissionForm").attr('action'),
                type: $("form#permissionForm").attr('method'),
                headers: {'X-CSRF-TOKEN' : token},
                data: formData,
                processData: false,
                contentType: false,
                beforeSend:function(){
                    $('div#respuesta').css('display', 'block');
                    $('div#respuesta').html(cargando);
                    $('.btn-primary').attr('disabled', true);
                },
                success:function(respuesta){
                    var alertMessage = mensajeExito(T.messages.permission_success.replace(':action', accion));
                    $('#respuesta').html(alertMessage);
                    $('div#respuesta').fadeIn();
                    if($("button#submit").attr('data') == 1)
                    {
                        $('#permissionForm').reset();
                        $('.validation-error-label').remove();
                    }
                    $('.btn-primary').attr('disabled', false);
                    $('div#respuesta').fadeOut(10000);
                }
            })  
            return false;
        },
        ignore: 'input[type=hidden], .select2-search__field',
        errorClass: 'validation-error-label',
        successClass: 'validation-valid-label',
        validClass: "validation-valid-label",
        highlight: function(element, errorClass) { $(element).removeClass(errorClass); },
        unhighlight: function(element, errorClass) { $(element).removeClass(errorClass); },
        errorPlacement: function (error, element){ errorPlacement(error, element); },
        success: function(label) { label.addClass("validation-valid-label").text(T.validation.valid) }
    });
});