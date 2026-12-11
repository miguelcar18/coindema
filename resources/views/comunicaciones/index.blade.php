@extends('layouts.base')

@section('titulo') {{ __('app.modules.communications.list') }} @stop

@section('cabecera-contenido')
	<!-- Page header -->
	<div class="page-header">
		<!-- Header content -->
		<div class="page-header-content">
			<div class="page-title">
				<h4><span class="text-semibold">{{ __('app.modules.communications.name') }}</span> - {{ __('app.modules.communications.list') }}</h4>
				<ul class="breadcrumb position-right">
					<li><a href="{{ URL::route('dashboard') }}">{{ __('app.common.home') }}</a></li>
					<li class="active">{{ __('app.modules.communications.list') }}</li>
				</ul>
			</div>
		</div>
		<!-- /header content -->
	</div>
	<!-- /page header -->
@stop
@section('contenido')
	<!-- Basic datatable -->
	<div class="panel panel-flat">
		<div class="panel-heading">
			<h5 class="panel-title">{{ __('app.modules.communications.registered') }}</h5>
		</div>
		<table class="table datatable-basic" id="tabla">
			<thead>
				<tr>
					<th>{{ __('app.fields.office_number') }}</th>
					<th>{{ __('app.fields.from') }}</th>
                    <th>{{ __('app.fields.to') }}</th>
					<th class="text-center" width="15%">{{ __('app.fields.actions') }}</th>
				</tr>
			</thead>
			<tbody>
				@foreach($comunicaciones as $comunicacion)
				<tr>
					<td>{{ $comunicacion->office_number }}</td>
					<td>{{ $comunicacion->from }}</td>
                    <td>{{ $comunicacion->to }}</td>
					<td class="text-center">
                        <a href="{{ URL::route('comunicaciones.show', $comunicacion->id) }}" data-rel="tooltip" title="{{ __('app.common.show') }} {{ $comunicacion->office_number }}" objeto="{{ $comunicacion->office_number }}"> 
                            <span class="btn btn-sm btn-info"> <i class="icon-eye"></i> </span> 
                        </a>
                        &nbsp;
                        <a href="{{ URL::route('comunicaciones.edit', $comunicacion->id) }}" class="tooltip-success editar" data-rel="tooltip" title="{{ __('app.common.edit') }} {{ $comunicacion->office_number }}" objeto="{{ $comunicacion->office_number }}" style="text-decoration:none;"> 
                            <span class="btn btn-sm btn-warning"> <i class="icon-pencil7"></i> </span> 
                        </a>
                        &nbsp;
                        <a href="#" data-id="{{ $comunicacion->id }}" class="tooltip-error borrar" data-rel="tooltip" title="{{ __('app.common.delete') }} {{ $comunicacion->office_number }}" objeto="{{ $comunicacion->id }}"> 
                            <span class="btn btn-sm btn-danger"> <i class="icon-trash"></i> </span> 
                        </a>
					</td>
				</tr>
				@endforeach
			</tbody>
		</table>
		<form action="{{ route('comunicaciones.destroy', 'USER_ID') }}" method="post" role="form" id="form-delete">
			@method('DELETE')
			@csrf
        </form>
	</div>
	<!-- /basic datatable -->
@stop
@section('javascripts')
	<script type="text/javascript" src="{{ asset('assets/js/plugins/tables/datatables/datatables.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/js/pages/datatables_basic.js') }}"></script>
	<script type="text/javascript">
		$("#tabla").DataTable({
			language: {
	            lengthMenu: 		"{{ __('js.datatables.length_menu') }}",
                zeroRecords: 		"{{ __('js.datatables.zero_records') }}",
                info: 				"{{ __('js.datatables.info') }}",
                infoEmpty: 			"{{ __('js.datatables.info_empty') }}",
                infoFiltered: 		"{{ __('js.datatables.info_filtered') }}",
                search:         	"{{ __('js.datatables.search') }}",
                paginate: {
                    "first":      	"{{ __('js.datatables.first') }}",
                    "last":       	"{{ __('js.datatables.last') }}",
                    "next":       	"{{ __('js.datatables.next') }}",
                    "previous": 	"{{ __('js.datatables.previous') }}"
                }
	        }
        });
        function mensaje(textoMensaje)
        {
            var alertMessage = '<div class="alert bg-success alert-styled-left">';
		    alertMessage+='<button type="button" class="close" data-dismiss="alert"><span>×</span><span class="sr-only">{{ __('app.common.close') }}</span></button>';
		    alertMessage+='<span class="text-bold">{{ __('app.common.success') }}! </span> '+textoMensaje;
		    alertMessage+='</div>';
            return alertMessage;
        }
        @if(Session::has('message-alert'))
            var mensaje1 = "{{ Session::get('message-alert') }}";
            $('#respuesta').empty();
            $('#respuesta').html(mensaje(mensaje1));
            $('#respuesta').fadeIn();
            $('#respuesta').fadeOut(10000);
        @endif
        if ($('.tooltip-error').length)
        {
           $('.tooltip-error').click(function () {
                var message = "{{ __('app.modules.communications.confirm_delete') }}";
                var id = $(this).data('id');
                var form = $('#form-delete');
                var action = form.attr('action').replace('USER_ID', id);
                var row =  $(this).parents('tr');
                if(confirm(message))
                {
                    row.fadeOut(1000);
                    $.post(action, form.serialize(), function(result) {
                        if (result.success) {
                            setTimeout (function () {
                                row.delay(1000).remove();
                                var alertMessage = mensaje(result.msg);
                                $('#respuesta').html(alertMessage);
                                $('#respuesta').fadeIn();
                                $('#respuesta').fadeOut(10000);
                            }, 1000);                
                        } 
                        else 
                        {
                            row.show();
                        }
                    }, 'json');
                } 
           });
        }
	</script>
@stop