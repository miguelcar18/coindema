@extends('layouts.base')

@section('titulo') {{ __('app.modules.inventory.data') }} @stop

@section('cabecera-contenido')
	<!-- Page header -->
	<div class="page-header">
		<!-- Header content -->
		<div class="page-header-content">
			<div class="page-title">
				<h4><span class="text-semibold">{{ __('app.modules.inventory.name') }}</span> - {{ __('app.common.show_data') }}</h4>
				<ul class="breadcrumb position-right">
					<li><a href="{{ URL::route('dashboard') }}">{{ __('app.common.home') }}</a></li>
					<li><a href="{{ URL::route('inventarios.index') }}">{{ __('app.modules.inventory.name') }}</a></li>
					<li class="active">{{ __('app.modules.inventory.data') }}</li>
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
			<h5 class="panel-title">{{ __('app.modules.inventory.data') }}</h5>
		</div>
	</div>
    <form action="{{ route('inventarios.destroy', $inventario->id) }}" method="post" id="form-eliminar-inventario" onsubmit="return confirm('{{ __('app.modules.inventory.confirm_delete') }}')">
						@method('DELETE')
						@csrf
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover table-lg">
            <tbody>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.product') }}:</b></td>
                    <td>{{ ucwords(strtolower(utf8_decode($inventario->producto))) }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.model') }}:</b></td>
                    <td>{{ $inventario->modelo }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.brand') }}:</b></td>
                    <td>{{ $inventario->marca }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.quantity') }}:</b></td>
                    <td>{{ $inventario->cantidad }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.serial') }}:</b></td>
                    <td>{{ $inventario->serial }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.department') }}:</b></td>
                    <td>{{ $inventario->department->nombre }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.observations') }}:</b></td>
                    <td>{{ $inventario->observaciones }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.actions') }}:</b></td>
                    <td>
                        <a href="{{ URL::route('inventarios.edit', $inventario->id) }}" class="tooltip-success editar" data-rel="tooltip" objeto="{{$inventario->id}}" style="text-decoration:none;">
                            <span class="btn btn-success"> 
                                <i class="icon-pencil7"> {{ __('app.common.edit') }}</i> 
                            </span>
                        </a>
                        &nbsp;
                        <a href="javascript:{}" class="tooltip-error borrar" data-rel="tooltip" objeto="{{$inventario->id}}" style="text-decoration:none;" onclick="return confirmSubmit(document.forms['form-eliminar-inventario'], '{{ __('app.modules.inventory.confirm_delete') }}');">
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