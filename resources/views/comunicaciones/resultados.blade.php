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
                    @if($order != "")
                        {{ __('app.fields.order') }}: {{ $order }},
                    @endif 
                    @if($date != "")
                         @php $separar =  explode('-', $date); @endphp
                         @php $fecham=  $separar[2].'/'.$separar[1].'/'.$separar[0]; @endphp
                        {{ __('app.fields.date') }}: {{ $fecham }}, 
                    @endif
                    @if($office_number != "")
                        {{ __('app.fields.office_number') }}: {{ $office_number }}, 
                    @endif
                    @if($from != "")
                        {{ __('app.fields.from') }} {{ $from }}, 
                    @endif
                    @if($to != "")
                        {{ __('app.fields.to') }} {{ $to }}, 
                    @endif
                    @if($subject != "")
                        {{ __('app.fields.subject') }} {{ $subject }}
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
                 @php $separar =  explode('-', $comunicacion->date); @endphp
                 @php $fechan=  $separar[2].'/'.$separar[1].'/'.$separar[0]; @endphp
				<tr>
					<td>{{ $comunicacion->order }}</td>
					<td>{{ $fechan }}</td>
                    <td>{{ $comunicacion->office_number }}</td>
                    <td>{{ $comunicacion->from }}</td>
                    <td>{{ $comunicacion->to }}</td>
                    <td>{{ $comunicacion->subject }}</td>
				</tr>
				@endforeach
			</tbody>
		</table>
        <form action="{{ route('comunicaciones.pdfResultados') }}" method="post" class="form-validate-general" target="_blank">
						@csrf
            <input type="hidden" name="order" value="{{ $order }}">
            <input type="hidden" name="date" value="{{ $date }}">
            <input type="hidden" name="office_number" value="{{ $office_number }}">
            <input type="hidden" name="from" value="{{ $from }}">
            <input type="hidden" name="to" value="{{ $to }}">
            <input type="hidden" name="subject" value="{{ $subject }}">
            @if(count($comunicaciones) > 0)
            <div class="text-right" style="padding: 20px 5px 20px 0">
                <button class="btn btn-primary" id="submit"><i class="icon-file-pdf position-right"></i> Ver Archivo PDF</button>
            </div>
            @endif
        </form>
	</div>
@stop