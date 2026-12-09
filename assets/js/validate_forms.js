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
            unidad: {
                required: true
            },
            marca: {
                required: true
            },
            modelo: {
                required: true
            },
            placa: {
                required: true
            },
            serial: {
                required: true
            },
            carroceria: {
                required: true
            },
            serial_motor: {
                required: true
            },
            color: {
                required: true
            },
            departamento: {
                required: true
            },
            estado: {
                required: true
            }
        },
        messages: {
            unidad: {
                required: T.validation.unit_required
            },
            marca: {
                required: T.validation.brand_required
            },
            modelo: {
                required: T.validation.model_required
            },
            placa: {
                required: T.validation.plate_required
            },
            serial: {
                required: T.validation.serial_required
            },
            carroceria: {
                required: T.validation.body_required
            },
            serial_motor: {
                required: T.validation.engine_serial_required
            },
            color: {
                required: T.validation.color_required
            },
            departamento: {
                required: T.validation.department_required
            },
            estado: {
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
            producto: {
                required: true
            },
            modelo: {
                required: true
            },
            marca: {
                required: true
            },
            cantidad: {
                required: true,
                number: true,
                min: 1
            },
            serial: {
                required: true
            },
            departamento: {
                required: true
            }
        },
        messages: {
            producto: {
                required: T.validation.product_required
            },
            modelo: {
                required: T.validation.model_required
            },
            marca: {
                required: T.validation.brand_required
            },
            cantidad: {
                required: T.validation.quantity_required, 
                number: T.validation.quantity_numeric,
                min: T.validation.quantity_min
            },
            serial: {
                required: T.validation.serial_required
            },
            departamento: {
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
            nombre: {
                required: true
            }
        },
        messages: {
            nombre: {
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
            orden: {
                required: true
            },
            numero_oficio: {
                required: true
            },
            fecha: {
                required: true
            },
            de: {
                required: true
            },
            para: {
                required: true
            },
            asunto: {
                required: true
            }
        },
        messages: {
            orden: {
                required: T.validation.order_required
            },
            numero_oficio: {
                required: T.validation.office_number_required
            },
            fecha: {
                required: T.validation.date_required
            },
            de: {
                required: T.validation.sender_required
            },
            para: {
                required: T.validation.recipient_required
            },
            asunto: {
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
    $("#permisoForm").validate({
        rules: {
            cedula: {
                required: true,
                number: true
            },
            nombre: {
                required: true
            },
            cargo: {
                required: true
            },
            tipo_personal: {
                required: true
            },
            adscrito: {
                required: true
            },
            tipo_permiso: {
                required: true
            },
            duracion: {
                required: true
            },
            desde: {
                required: true
            },
            hasta: {
                required: true
            }
        },
        messages: {
            cedula: {
                required: T.validation.id_card_required,
                number: T.validation.id_card_numeric
            },
            nombre: {
                required: T.validation.name_field_required
            },
            cargo: {
                required: T.validation.position_required
            },
            tipo_personal: {
                required: T.validation.staff_type_required
            },
            adscrito: {
                required: T.validation.assigned_to_required
            },
            tipo_permiso: {
                required: T.validation.permit_type_required
            },
            duracion: {
                required: T.validation.duration_required
            },
            desde: {
                required: T.validation.start_date_required
            },
            hasta: {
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
            var formData = new FormData($("form#permisoForm")[0]);
            $.ajax({
                url:  $("form#permisoForm").attr('action'),
                type: $("form#permisoForm").attr('method'),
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
                    var alertMessage = mensajeExito(T.messages.permit_success.replace(':action', accion));
                    $('#respuesta').html(alertMessage);
                    $('div#respuesta').fadeIn();
                    if($("button#submit").attr('data') == 1)
                    {
                        $('#permisoForm').reset();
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