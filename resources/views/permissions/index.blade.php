@extends('layouts.base')

@section('titulo') {{ __('app.modules.permissions.list') }} @stop

@section('cabecera-contenido')
	<!-- Page header -->
	<div class="page-header">
		<!-- Header content -->
		<div class="page-header-content">
			<div class="page-title">
				<h4><span class="text-semibold">{{ __('app.modules.permissions.name') }}</span> - {{ __('app.modules.permissions.list') }}</h4>
				<ul class="breadcrumb position-right">
					<li><a href="{{ URL::route('dashboard') }}">{{ __('app.common.home') }}</a></li>
					<li class="active">{{ __('app.modules.permissions.list') }}</li>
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
			<h5 class="panel-title">{{ __('app.modules.permissions.registered') }}</h5>
		</div>
		<table class="table datatable-basic" id="tabla">
			<thead>
				<tr>
					<th>{{ __('app.fields.id_card') }}</th>
					<th>{{ __('app.fields.full_name') }}</th>
                    <th>{{ __('app.fields.permission_type') }}</th>
                    <th>{{ __('app.fields.status') }}</th>
					<th class="text-center">{{ __('app.fields.actions') }}</th>
				</tr>
			</thead>
			<tbody>
				@foreach($permissions as $permission)
				<tr>
					<td>{{ number_format($permission->id_card, 0, '', '.') }}</td>
					<td>{{ $permission->name}}</td>
                    <td>{{ $permission->permission_type }}</td>
                    <td>
                        @if($permission->approval == 1)
                            {{ __('app.status.approved') }}
                        @elseif($permission->approval == 0)
                            {{ __('app.status.rejected') }}
                        @endif
                    </td>
					<td class="text-center">
                        <a href="{{ URL::route('permissions.show', $permission->id) }}" data-rel="tooltip" title="{{ __('app.common.show') }} {{ $permission->id_card }}" objeto="{{ $permission->id_card }}"> 
                            <span class="btn btn-sm btn-info"> <i class="icon-eye"></i> </span> 
                        </a>
                        &nbsp;
                        <a href="{{ URL::route('permissions.edit', $permission->id) }}" class="tooltip-success editar" data-rel="tooltip" title="{{ __('app.common.edit') }} {{ $permission->id_card }}" objeto="{{ $permission->id_card }}" style="text-decoration:none;"> 
                            <span class="btn btn-sm btn-warning"> <i class="icon-pencil7"></i> </span> 
                        </a>
                        &nbsp;
                        <a href="#" data-id="{{ $permission->id }}" class="tooltip-error borrar" data-rel="tooltip" title="{{ __('app.common.delete') }} {{ $permission->id_card }}" objeto="{{ $permission->id }}"> 
                            <span class="btn btn-sm btn-danger"> <i class="icon-trash"></i> </span> 
                        </a>
                        &nbsp;
                        <a href="{{ URL::route('permissions.report', $permission->id) }}" data-rel="tooltip" title="{{ __('app.common.payment_order') }} {{ $permission->id }}" objeto="{{ $permission->id }}" target="_blank"> 
                            <span class="btn btn-sm bg-brown"> <i class="icon-file-pdf"></i> </span> 
                        </a>
					</td>
				</tr>
				@endforeach
			</tbody>
		</table>
		<form action="{{ route('permissions.destroy', 'USER_ID') }}" method="post" role="form" id="form-delete">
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
                var message = "{{ __('app.modules.permissions.confirm_delete') }}";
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