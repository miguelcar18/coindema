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
                    @if($unit != "")
                        {{ __('app.fields.unit') }}: {{ $unit }},
                    @endif 
                    @if($brand != "")
                        {{ __('app.fields.brand') }}: {{ $brand }}, 
                    @endif
                    @if($model != "")
                        {{ __('app.fields.model') }}: {{ $model }}, 
                    @endif
                    @if($plate != "")
                        {{ __('app.fields.plate') }}: {{ $plate }}, 
                    @endif
                    @if($color != "")
                        {{ __('app.fields.color') }}: {{ $color }}, 
                    @endif
                    @if($department_id != "")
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
					<td>{{ $vehiculo->unit }}</td>
					<td>{{ $vehiculo->brand }}</td>
                    <td>{{ $vehiculo->model }}</td>
                    <td>{{ $vehiculo->plate }}</td>
                    <td>{{ $vehiculo->color }}</td>
                    <td>{{ $vehiculo->department->name }}</td>
				</tr>
				@endforeach
			</tbody>
		</table>
        <form action="{{ route('vehiculos.pdfResultados') }}" method="post" class="form-validate-general" target="_blank">
						@csrf
            <input type="hidden" name="unit" value="{{ $unit }}">
            <input type="hidden" name="brand" value="{{ $brand }}">
            <input type="hidden" name="model" value="{{ $model }}">
            <input type="hidden" name="plate" value="{{ $plate }}">
            <input type="hidden" name="serial" value="{{ $serial }}">
            <input type="hidden" name="body" value="{{ $body }}">
            <input type="hidden" name="engine_serial" value="{{ $engine_serial }}">
            <input type="hidden" name="color" value="{{ $color }}">
            <input type="hidden" name="department_id" value="{{ $department_id }}">
            <input type="hidden" name="status" value="{{ $status }}">
            @if(count($vehiculos) > 0)
            <div class="text-right" style="padding: 20px 5px 20px 0">
                <button class="btn btn-primary" id="submit"><i class="icon-file-pdf position-right"></i> Ver Archivo PDF</button>
            </div>
            @endif
        </form>
	</div>
@stop