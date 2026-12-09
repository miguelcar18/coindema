@extends('layouts.base')

@section('titulo') {{ __('app.modules.vehicles.data') }} @stop

@section('cabecera-contenido')
	<!-- Page header -->
	<div class="page-header">
		<!-- Header content -->
		<div class="page-header-content">
			<div class="page-title">
				<h4><span class="text-semibold">{{ __('app.modules.vehicles.name') }}</span> - {{ __('app.common.show_data') }}</h4>
				<ul class="breadcrumb position-right">
					<li><a href="{{ URL::route('dashboard') }}">{{ __('app.common.home') }}</a></li>
					<li><a href="{{ URL::route('vehiculos.index') }}">{{ __('app.modules.vehicles.name') }}</a></li>
					<li class="active">{{ __('app.modules.vehicles.data') }}</li>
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
			<h5 class="panel-title">{{ __('app.modules.vehicles.data') }}</h5>
		</div>
	</div>
    <form action="{{ route('vehiculos.destroy', $vehiculo->id) }}" method="post" id="form-eliminar-vehiculo" onsubmit="return confirm('{{ __('app.modules.vehicles.confirm_delete') }}')">
						@method('DELETE')
						@csrf
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover table-lg">
            <tbody>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.unit') }}:</b></td>
                    <td>{{ $vehiculo->unidad }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.brand') }}:</b></td>
                    <td>{{ $vehiculo->marca }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.model') }}:</b></td>
                    <td>{{ $vehiculo->modelo }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.plate') }}:</b></td>
                    <td>{{ $vehiculo->placa }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.serial') }}:</b></td>
                    <td>{{ $vehiculo->serial }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.body') }}:</b></td>
                    <td>{{ $vehiculo->carroceria }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.serial') }} del motor:</b></td>
                    <td>{{ $vehiculo->serial_motor }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.color') }}:</b></td>
                    <td>{{ $vehiculo->color }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.department') }}:</b></td>
                    <td>{{ $vehiculo->department->nombre }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.status') }}:</b></td>
                    <td>{{ $vehiculo->estado }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.actions') }}:</b></td>
                    <td>
                        <a href="{{ URL::route('vehiculos.edit', $vehiculo->id) }}" class="tooltip-success editar" data-rel="tooltip" objeto="{{$vehiculo->id}}" style="text-decoration:none;">
                            <span class="btn btn-success"> 
                                <i class="icon-pencil7"> {{ __('app.common.edit') }}</i> 
                            </span>
                        </a>
                        &nbsp;
                        <a href="javascript:{}" class="tooltip-error borrar" data-rel="tooltip" objeto="{{$vehiculo->id}}" style="text-decoration:none;" onclick="return confirmSubmit(document.forms['form-eliminar-vehiculo'], '{{ __('app.modules.vehicles.confirm_delete') }}');">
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