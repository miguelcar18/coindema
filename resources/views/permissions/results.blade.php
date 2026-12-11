@extends('layouts.base')

@section('titulo') {{ __('app.modules.permissions.results') }} @stop

@section('cabecera-contenido')
	<!-- Page header -->
	<div class="page-header">
		<!-- Header content -->
		<div class="page-header-content">
			<div class="page-title">
				<h4><span class="text-semibold">{{ __('app.modules.permissions.name') }}</span> - {{ __('app.modules.permissions.list') }}</h4>
				<ul class="breadcrumb position-right">
					<li><a href="{{ URL::route('dashboard') }}">{{ __('app.common.home') }}</a></li>
					<li class="active">{{ __('app.modules.permissions.results') }}</li>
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
                {{ __('app.modules.permissions.results') }} (
                    @if($permission_type != "")
                        {{ __('app.fields.permission_type') }}: {{ $permission_type }},
                    @endif 
                    @if($sinceSql != "")
                         @php $separarDesde =  explode('-', $sinceSql); @endphp
                         @php $fechaDesde=  $separarDesde[2].'/'.$separarDesde[1].'/'.$separarDesde[0]; @endphp
                        {{ __('app.fields.since') }} {{ $fechaDesde }}, 
                    @endif
                    @if($untilSql != "")
                         @php $separarHasta =  explode('-', $untilSql); @endphp
                         @php $fechaHasta=  $separarHasta[2].'/'.$separarHasta[1].'/'.$separarHasta[0]; @endphp
                        {{ __('app.fields.until') }} {{ $fechaHasta }}, 
                    @endif
                    @if($substitute != "")
                        @if($substitute == 1)
                            {{ __('app.status.with_substitutes') }}
                        @elseif($substitute == 0)
                            {{ __('app.status.without_substitutes') }}
                        @endif
                    @endif
                    @if($approval != "")
                        @if($approval == 1)
                            {{ __('app.status.approved_plural') }}
                        @elseif($approval == 0)
                            {{ __('app.status.rejected_plural') }}
                        @endif
                    @endif
                )<br>
                {{ __('app.common.total_results') }}: {{ count($permissions) }} 
            </h5>
		</div>
		<table class="table datatable-basic" id="tabla">
			<thead>
				<tr>
					<th>{{ __('app.fields.id_card') }}</th>
					<th>{{ __('app.fields.full_name') }}</th>
                    <th>{{ __('app.fields.permission_type') }}</th>
                    <th>{{ __('app.fields.since') }}</th>
                    <th>{{ __('app.fields.until') }}</th>
                    <th>{{ __('app.fields.status') }}</th>
				</tr>
			</thead>
			<tbody>
				@foreach($permissions as $permission)
                 @php $separarDesde =  explode('-', $permission->since); @endphp
                 @php $fechaDesde=  $separarDesde[2].'/'.$separarDesde[1].'/'.$separarDesde[0]; @endphp
                 @php $separarHasta =  explode('-', $permission->until); @endphp
                     @php $fechaHasta=  $separarHasta[2].'/'.$separarHasta[1].'/'.$separarHasta[0]; @endphp
				<tr>
					<td>{{ number_format($permission->id_card, 0, '', '.') }}</td>
					<td>{{ $permission->name}}</td>
                    <td>{{ $permission->permission_type }}</td>
                    <td>{{ $fechaDesde }}</td>
                    <td>{{ $fechaHasta }}</td>
                    <td>
                        @if($permission->approval == 1)
                            {{ __('app.status.approved') }}
                        @elseif($permission->approval == 0)
                            {{ __('app.status.rejected') }}
                        @endif
                    </td>
				</tr>
				@endforeach
			</tbody>
		</table>
        <form action="{{ route('permissions.pdfResults') }}" method="post" class="form-validate-general" target="_blank">
						@csrf
            <input type="hidden" name="permission_type" value="{{ $permission_type }}">
            <input type="hidden" name="since" value="{{ $sinceSql }}">
            <input type="hidden" name="until" value="{{ $untilSql }}">
            <input type="hidden" name="substitute" value="{{ $substitute }}">
            <input type="hidden" name="approval" value="{{ $approval }}">
            @if(count($permissions) > 0)
            <div class="text-right" style="padding: 20px 5px 20px 0">
                <button class="btn btn-primary" id="submit"><i class="icon-file-pdf position-right"></i> Ver Archivo PDF</button>
            </div>
            @endif
        </form>
	</div>
@stop