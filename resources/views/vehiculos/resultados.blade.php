@extends('layouts.base')

@section('titulo') {{ __('app.modules.vehicles.results') }} @stop

@section('cabecera-contenido')
	<!-- Page header -->
	<div class="page-header">
		<!-- Header content -->
		<div class="page-header-content">
			<div class="page-title">
				<h4><span class="text-semibold">{{ __('app.modules.vehicles.name') }}</span> - {{ __('app.modules.vehicles.list') }}</h4>
				<ul class="breadcrumb position-right">
					<li><a href="{{ URL::route('dashboard') }}">{{ __('app.common.home') }}</a></li>
					<li class="active">{{ __('app.modules.vehicles.results') }}</li>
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
                {{ __('app.modules.vehicles.results') }} (
                    @if($unidad != "")
                        {{ __('app.fields.unit') }}: {{ $unidad }},
                    @endif 
                    @if($marca != "")
                        {{ __('app.fields.brand') }}: {{ $marca }}, 
                    @endif
                    @if($modelo != "")
                        {{ __('app.fields.model') }}: {{ $modelo }}, 
                    @endif
                    @if($placa != "")
                        {{ __('app.fields.plate') }}: {{ $placa }}, 
                    @endif
                    @if($color != "")
                        {{ __('app.fields.color') }}: {{ $color }}, 
                    @endif
                    @if($departamento != "")
                        {{ __('app.fields.department') }}: {{ $nombreDep }}
                    @endif
                )<br>
                {{ __('app.common.total_results') }}: {{ count($vehiculos) }} 
            </h5>
		</div>
		<table class="table datatable-basic" id="tabla">
			<thead>
				<tr>
					<th>{{ __('app.fields.unit') }}</th>
					<th>{{ __('app.fields.brand') }}</th>
                    <th>{{ __('app.fields.model') }}</th>
                    <th>{{ __('app.fields.plate') }}</th>
                    <th>{{ __('app.fields.color') }}</th>
                    <th>{{ __('app.fields.department') }}</th>
				</tr>
			</thead>
			<tbody>
				@foreach($vehiculos as $vehiculo)
				<tr>
					<td>{{ $vehiculo->unidad }}</td>
					<td>{{ $vehiculo->marca }}</td>
                    <td>{{ $vehiculo->modelo }}</td>
                    <td>{{ $vehiculo->placa }}</td>
                    <td>{{ $vehiculo->color }}</td>
                    <td>{{ $vehiculo->department->nombre }}</td>
				</tr>
				@endforeach
			</tbody>
		</table>
        <form action="{{ route('vehiculos.pdfResultados') }}" method="post" class="form-validate-general" target="_blank">
						@csrf
            <input type="hidden" name="unidad" value="{{ $unidad }}">
            <input type="hidden" name="marca" value="{{ $marca }}">
            <input type="hidden" name="modelo" value="{{ $modelo }}">
            <input type="hidden" name="placa" value="{{ $placa }}">
            <input type="hidden" name="serial" value="{{ $serial }}">
            <input type="hidden" name="carroceria" value="{{ $carroceria }}">
            <input type="hidden" name="serial_motor" value="{{ $serial_motor }}">
            <input type="hidden" name="color" value="{{ $color }}">
            <input type="hidden" name="departamento" value="{{ $departamento }}">
            <input type="hidden" name="estado" value="{{ $estado }}">
            @if(count($vehiculos) > 0)
            <div class="text-right" style="padding: 20px 5px 20px 0">
                <button class="btn btn-primary" id="submit"><i class="icon-file-pdf position-right"></i> Ver Archivo PDF</button>
            </div>
            @endif
        </form>
	</div>
@stop