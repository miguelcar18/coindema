@extends('layouts.base')

@section('titulo') {{ __('app.modules.users.list') }} @stop

@section('cabecera-contenido')
	<!-- Page header -->
	<div class="page-header">
		<!-- Header content -->
		<div class="page-header-content">
			<div class="page-title">
				<h4><span class="text-semibold">{{ __('app.modules.users.name') }}</span> - {{ __('app.modules.users.list') }}</h4>
				<ul class="breadcrumb position-right">
					<li><a href="{{ URL::route('dashboard') }}">{{ __('app.common.home') }}</a></li>
					<li class="active">{{ __('app.modules.users.list') }}</li>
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
			<h5 class="panel-title">{{ __('app.modules.users.registered') }}</h5>
		</div>
		<table class="table datatable-basic" id="tabla">
			<thead>
				<tr>
					<th>{{ __('app.fields.full_name') }}</th>
					<th>{{ __('app.fields.email') }}</th>
					<th>{{ __('app.fields.username') }}</th>
					<th>{{ __('app.fields.role') }}</th>
					<th class="text-center">{{ __('app.fields.actions') }}</th>
				</tr>
			</thead>
			<tbody>
				@foreach($users as $user)
				<tr>
					<td>{{ $user->name }}</td>
					<td>{{ $user->email }}</td>
					<td>{{ $user->username }}</td>
					<td class="text-center">
						@if($user->rol == 1)
							<span class="label label-success">{{ __('app.common.administrator') }}</span>
                        @elseif($user->rol == 0)
                        	<span class="label label-info">{{ __('app.common.user') }}</span>
                        @endif
					</td>
					<td class="text-center">
						<a href="{{ URL::route('users.show', $user->id) }}" data-rel="tooltip" title="{{ __('app.common.show') }} {{ $user->username }}" objeto="{{ $user->username }}"> 
                            <span class="btn btn-sm btn-info"> <i class="icon-eye"></i> </span> 
                        </a>
                        {{--
                        &nbsp;
                        <a href="{{ URL::route('users.edit', $user->id) }}" class="tooltip-success editar" data-rel="tooltip" title="{{ __('app.common.edit') }} {{ $user->username }}" objeto="{{ $user->username }}" style="text-decoration:none;"> 
                            <span class="btn btn-sm btn-warning"> <i class="icon-pencil7"></i> </span> 
                        </a>
                        --}}
                        &nbsp;
                        <a href="#" data-id="{{ $user->id }}" class="tooltip-error borrar" data-rel="tooltip" title="{{ __('app.common.delete') }} {{ $user->username }}" objeto="{{ $user->id }}"> 
                            <span class="btn btn-sm btn-danger"> <i class="icon-trash"></i> </span> 
                        </a>
					</td>
				</tr>
				@endforeach
			</tbody>
		</table>
		<form action="{{ route('users.destroy', 'USER_ID') }}" method="post" role="form" id="form-delete">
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
            var mensaje1 = "{{ Session::get('message') }}";
            $('#respuesta').empty();
            $('#respuesta').html(mensaje(mensaje1));
            $('#respuesta').fadeIn();
            $('#respuesta').fadeOut(10000);
        @endif
        if ($('.tooltip-error').length)
        {
           $('.tooltip-error').click(function () {
                var message = "{{ __('app.modules.users.confirm_delete') }}";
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