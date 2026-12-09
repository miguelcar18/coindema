@extends('layouts.base')

@section('titulo') {{ __('app.modules.permits.results') }} @stop

@section('cabecera-contenido')
	<!-- Page header -->
	<div class="page-header">
		<!-- Header content -->
		<div class="page-header-content">
			<div class="page-title">
				<h4><span class="text-semibold">{{ __('app.modules.permits.name') }}</span> - {{ __('app.modules.permits.list') }}</h4>
				<ul class="breadcrumb position-right">
					<li><a href="{{ URL::route('dashboard') }}">{{ __('app.common.home') }}</a></li>
					<li class="active">{{ __('app.modules.permits.results') }}</li>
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
                {{ __('app.modules.permits.results') }} (
                    @if($tipo_permiso != "")
                        {{ __('app.fields.permit_type') }}: {{ $tipo_permiso }},
                    @endif 
                    @if($desdeSql != "")
                        {{--*/ $separarDesde =  explode('-', $desdeSql) /*--}}
                        {{--*/ $fechaDesde=  $separarDesde[2].'/'.$separarDesde[1].'/'.$separarDesde[0] /*--}}
                        {{ __('app.fields.since') }} {{ $fechaDesde }}, 
                    @endif
                    @if($hastaSql != "")
                        {{--*/ $separarHasta =  explode('-', $hastaSql) /*--}}
                        {{--*/ $fechaHasta=  $separarHasta[2].'/'.$separarHasta[1].'/'.$separarHasta[0] /*--}}
                        {{ __('app.fields.until') }} {{ $fechaHasta }}, 
                    @endif
                    @if($suplente != "")
                        @if($suplente == 1)
                            {{ __('app.status.with_substitutes') }}
                        @elseif($suplente == 0)
                            {{ __('app.status.without_substitutes') }}
                        @endif
                    @endif
                    @if($aprobacion != "")
                        @if($aprobacion == 1)
                            {{ __('app.status.approved_plural') }}
                        @elseif($aprobacion == 0)
                            {{ __('app.status.rejected_plural') }}
                        @endif
                    @endif
                )<br>
                {{ __('app.common.total_results') }}: {{ count($permisos) }} 
            </h5>
		</div>
		<table class="table datatable-basic" id="tabla">
			<thead>
				<tr>
					<th>{{ __('app.fields.id_card') }}</th>
					<th>{{ __('app.fields.full_name') }}</th>
                    <th>{{ __('app.fields.permit_type') }}</th>
                    <th>{{ __('app.fields.since') }}</th>
                    <th>{{ __('app.fields.until') }}</th>
                    <th>{{ __('app.fields.status') }}</th>
				</tr>
			</thead>
			<tbody>
				@foreach($permisos as $permiso)
                {{--*/ $separarDesde =  explode('-', $permiso->desde) /*--}}
                {{--*/ $fechaDesde=  $separarDesde[2].'/'.$separarDesde[1].'/'.$separarDesde[0] /*--}}
                {{--*/ $separarHasta =  explode('-', $permiso->hasta) /*--}}
                    {{--*/ $fechaHasta=  $separarHasta[2].'/'.$separarHasta[1].'/'.$separarHasta[0] /*--}}
				<tr>
					<td>{{ number_format($permiso->cedula, 0, '', '.') }}</td>
					<td>{{ $permiso->nombre}}</td>
                    <td>{{ $permiso->tipo_permiso }}</td>
                    <td>{{ $fechaDesde }}</td>
                    <td>{{ $fechaHasta }}</td>
                    <td>
                        @if($permiso->aprobacion == 1)
                            {{ __('app.status.approved') }}
                        @elseif($permiso->aprobacion == 0)
                            {{ __('app.status.rejected') }}
                        @endif
                    </td>
				</tr>
				@endforeach
			</tbody>
		</table>
        <form action="{{ route('permisos.pdfResultados') }}" method="post" class="form-validate-general" target="_blank">
						@csrf
            <input type="hidden" name="tipo_permiso" value="{{ $tipo_permiso }}">
            <input type="hidden" name="desde" value="{{ $desdeSql }}">
            <input type="hidden" name="hasta" value="{{ $hastaSql }}">
            <input type="hidden" name="suplente" value="{{ $suplente }}">
            <input type="hidden" name="aprobacion" value="{{ $aprobacion }}">
            @if(count($permisos) > 0)
            <div class="text-right" style="padding: 20px 5px 20px 0">
                <button class="btn btn-primary" id="submit"><i class="icon-file-pdf position-right"></i> Ver Archivo PDF</button>
            </div>
            @endif
        </form>
	</div>
@stop