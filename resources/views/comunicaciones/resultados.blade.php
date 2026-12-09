@extends('layouts.base')

@section('titulo') {{ __('app.modules.communications.results') }} @stop

@section('cabecera-contenido')
	<!-- Page header -->
	<div class="page-header">
		<!-- Header content -->
		<div class="page-header-content">
			<div class="page-title">
				<h4><span class="text-semibold">{{ __('app.modules.communications.name') }}</span> - {{ __('app.modules.communications.list') }}</h4>
				<ul class="breadcrumb position-right">
					<li><a href="{{ URL::route('dashboard') }}">{{ __('app.common.home') }}</a></li>
					<li class="active">{{ __('app.modules.communications.results') }}</li>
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
                {{ __('app.modules.communications.results') }} (
                    @if($orden != "")
                        {{ __('app.fields.order') }}: {{ $orden }},
                    @endif 
                    @if($fecha != "")
                        {{--*/ $separar =  explode('-', $fecha) /*--}}
                        {{--*/ $fecham=  $separar[2].'/'.$separar[1].'/'.$separar[0] /*--}}
                        {{ __('app.fields.date') }}: {{ $fecham }}, 
                    @endif
                    @if($numero_oficio != "")
                        {{ __('app.fields.office_number') }}: {{ $numero_oficio }}, 
                    @endif
                    @if($de != "")
                        {{ __('app.fields.from') }} {{ $de }}, 
                    @endif
                    @if($para != "")
                        {{ __('app.fields.to') }} {{ $para }}, 
                    @endif
                    @if($asunto != "")
                        {{ __('app.fields.subject') }} {{ $asunto }}
                    @endif
                )<br>
                {{ __('app.common.total_results') }}: {{ count($comunicaciones) }} 
            </h5>
		</div>
		<table class="table datatable-basic" id="tabla">
			<thead>
				<tr>
					<th>{{ __('app.fields.order') }}</th>
					<th>{{ __('app.fields.date') }}</th>
                    <th>{{ __('app.fields.office_number') }}</th>
                    <th>{{ __('app.fields.from') }}</th>
                    <th>{{ __('app.fields.to') }}</th>
                    <th>{{ __('app.fields.subject') }}</th>
				</tr>
			</thead>
			<tbody>
				@foreach($comunicaciones as $comunicacion)
                {{--*/ $separar =  explode('-', $comunicacion->fecha) /*--}}
                {{--*/ $fechan=  $separar[2].'/'.$separar[1].'/'.$separar[0] /*--}}
				<tr>
					<td>{{ $comunicacion->orden }}</td>
					<td>{{ $fechan }}</td>
                    <td>{{ $comunicacion->numero_oficio }}</td>
                    <td>{{ $comunicacion->de }}</td>
                    <td>{{ $comunicacion->para }}</td>
                    <td>{{ $comunicacion->asunto }}</td>
				</tr>
				@endforeach
			</tbody>
		</table>
        <form action="{{ route('comunicaciones.pdfResultados') }}" method="post" class="form-validate-general" target="_blank">
						@csrf
            <input type="hidden" name="orden" value="{{ $orden }}">
            <input type="hidden" name="fecha" value="{{ $fecha }}">
            <input type="hidden" name="numero_oficio" value="{{ $numero_oficio }}">
            <input type="hidden" name="de" value="{{ $de }}">
            <input type="hidden" name="para" value="{{ $para }}">
            <input type="hidden" name="asunto" value="{{ $asunto }}">
            @if(count($comunicaciones) > 0)
            <div class="text-right" style="padding: 20px 5px 20px 0">
                <button class="btn btn-primary" id="submit"><i class="icon-file-pdf position-right"></i> Ver Archivo PDF</button>
            </div>
            @endif
        </form>
	</div>
@stop