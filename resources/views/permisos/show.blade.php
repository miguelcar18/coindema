@extends('layouts.base')

@section('titulo') {{ __('app.modules.permits.data') }} @stop

@section('cabecera-contenido')
	<!-- Page header -->
	<div class="page-header">
		<!-- Header content -->
		<div class="page-header-content">
			<div class="page-title">
				<h4><span class="text-semibold">{{ __('app.modules.permits.name') }}</span> - {{ __('app.common.show_data') }}</h4>
				<ul class="breadcrumb position-right">
					<li><a href="{{ URL::route('dashboard') }}">{{ __('app.common.home') }}</a></li>
					<li><a href="{{ URL::route('permisos.index') }}">{{ __('app.modules.permits.name') }}</a></li>
					<li class="active">{{ __('app.modules.permits.data') }}</li>
				</ul>
			</div>
		</div>
		<!-- /header content -->
	</div>
	<!-- /page header -->
@stop
@section('contenido')
	<!-- Basic table -->
	<div class="panel panel-flat">
		<div class="panel-heading">
			<h5 class="panel-title">{{ __('app.modules.permits.data') }}</h5>
		</div>
	</div>
    <form action="{{ route('permisos.destroy', $permiso->id) }}" method="post" id="form-eliminar-permiso" onsubmit="return confirm('{{ __('app.modules.permits.confirm_delete') }}')">
						@method('DELETE')
						@csrf
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover table-lg">
            <tbody>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.id_card') }}:</b></td>
                    <td>{{ number_format($permiso->cedula, 0, '', '.') }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.full_name') }}:</b></td>
                    <td>{{ $permiso->nombre }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.position') }}:</b></td>
                    <td>{{ $permiso->cargo }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.staff_type') }}:</b></td>
                    <td>{{ $permiso->tipo_personal }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.assigned_to') }}:</b></td>
                    <td>{{ $permiso->adscrito }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.permit_type') }}:</b></td>
                    <td>{{ $permiso->tipo_permiso }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.duration') }}:</b></td>
                    <td>{{ $permiso->duracion }}</td>
                </tr>
                <tr>
                    {{--*/ $separarDesde =  explode('-', $permiso->desde) /*--}}
                    {{--*/ $fechaDesde=  $separarDesde[2].'/'.$separarDesde[1].'/'.$separarDesde[0] /*--}}
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.date_from') }}:</b></td>
                    <td>{{ $fechaDesde }}</td>
                </tr>
                <tr>
                    {{--*/ $separarHasta =  explode('-', $permiso->hasta) /*--}}
                    {{--*/ $fechaHasta=  $separarHasta[2].'/'.$separarHasta[1].'/'.$separarHasta[0] /*--}}
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.date_to') }}:</b></td>
                    <td>{{ $fechaHasta }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.substitute') }}:</b></td>
                    <td>
                        @if($permiso->suplente == 1)
                            {{ __('app.common.yes') }}
                        @elseif($permiso->suplente == 0)
                            {{ __('app.common.no') }}
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.status') }}:</b></td>
                    <td>
                        @if($permiso->aprobacion == 1)
                            {{ __('app.status.approved') }}
                        @elseif($permiso->aprobacion == 0)
                            {{ __('app.status.rejected') }}
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.actions') }}:</b></td>
                    <td>
                        <a href="{{ URL::route('permisos.edit', $permiso->id) }}" class="tooltip-success editar" data-rel="tooltip" objeto="{{$permiso->id}}" style="text-decoration:none;">
                            <span class="btn btn-success"> 
                                <i class="icon-pencil7"> {{ __('app.common.edit') }}</i> 
                            </span>
                        </a>
                        &nbsp;
                        <a href="javascript:{}" class="tooltip-error borrar" data-rel="tooltip" objeto="{{$permiso->id}}" style="text-decoration:none;" onclick="return confirmSubmit(document.forms['form-eliminar-permiso'], '{{ __('app.modules.permits.confirm_delete') }}');">
                            <span class="btn btn-danger"> 
                                <i class="icon-trash">&nbsp;{{ __('app.common.delete') }}</i> 
                            </span>
                        </a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    </form>
	<!-- /basic table -->
@stop