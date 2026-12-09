@extends('layouts.base')

@section('titulo') {{ __('app.modules.inventory.results') }} @stop

@section('cabecera-contenido')
	<!-- Page header -->
	<div class="page-header">
		<!-- Header content -->
		<div class="page-header-content">
			<div class="page-title">
				<h4><span class="text-semibold">{{ __('app.modules.inventory.name') }}</span> - {{ __('app.modules.inventory.list') }}</h4>
				<ul class="breadcrumb position-right">
					<li><a href="{{ URL::route('dashboard') }}">{{ __('app.common.home') }}</a></li>
					<li class="active">{{ __('app.modules.inventory.results') }}</li>
				</ul>
			</div>
		</div>
		<!-- /header content -->
	</div>
	<!-- /page header -->
@stop
@section('contenido')
	<div class="panel panel-flat">
		<div class="panel-heading">
			<h5 class="panel-title">
                {{ __('app.modules.inventory.results') }} (
                    @if($producto != "")
                        {{ __('app.fields.product') }}: {{ $producto }},
                    @endif 
                    @if($modelo != "")
                        {{ __('app.fields.model') }}: {{ $modelo }}, 
                    @endif
                    @if($marca != "")
                        {{ __('app.fields.brand') }}: {{ $marca }}, 
                    @endif
                    @if($cantidad != "")
                        {{ __('app.fields.quantity') }}: {{ $cantidad }}, 
                    @endif
                    @if($serial != "")
                        {{ __('app.fields.serial') }}: {{ $serial }}, 
                    @endif
                    @if($departamento != "")
                        {{ __('app.fields.department') }}: {{ $nombreDep }}
                    @endif
                )<br>
                {{ __('app.common.total_results') }}: {{ count($inventarios) }} 
            </h5>
		</div>
		<table class="table datatable-basic" id="tabla">
			<thead>
				<tr>
					<th>{{ __('app.fields.product') }}</th>
					<th>{{ __('app.fields.model') }}</th>
                    <th>{{ __('app.fields.brand') }}</th>
                    <th>{{ __('app.fields.quantity') }}</th>
                    <th>{{ __('app.fields.serial') }}</th>
                    <th>{{ __('app.fields.department') }}</th>
				</tr>
			</thead>
			<tbody>
				@foreach($inventarios as $inventario)
				<tr>
					<td>{{ ucwords(strtolower($inventario->producto)) }}</td>
					<td>{{ $inventario->modelo }}</td>
                    <td>{{ $inventario->marca }}</td>
                    <td>{{ $inventario->cantidad }}</td>
                    <td>{{ $inventario->serial }}</td>
                    <td>{{ $inventario->department->nombre }}</td>
				</tr>
				@endforeach
			</tbody>
		</table>
        <form action="{{ route('inventarios.pdfResultados') }}" method="post" class="form-validate-general" target="_blank">
						@csrf
            <input type="hidden" name="producto" value="{{ $producto }}">
            <input type="hidden" name="modelo" value="{{ $modelo }}">
            <input type="hidden" name="marca" value="{{ $marca }}">
            <input type="hidden" name="cantidad" value="{{ $cantidad }}">
            <input type="hidden" name="serial" value="{{ $serial }}">
            <input type="hidden" name="departamento" value="{{ $departamento }}">
            @if(count($inventarios) > 0)
            <div class="text-right" style="padding: 20px 5px 20px 0">
                <button class="btn btn-primary" id="submit"><i class="icon-file-pdf position-right"></i> Ver Archivo PDF</button>
            </div>
            @endif
        </form>
	</div>
@stop