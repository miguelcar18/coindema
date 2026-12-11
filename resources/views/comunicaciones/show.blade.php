@extends('layouts.base')

@section('titulo') {{ __('app.modules.communications.data') }} @stop

@section('cabecera-contenido')
	<!-- Page header -->
	<div class="page-header">
		<!-- Header content -->
		<div class="page-header-content">
			<div class="page-title">
				<h4><span class="text-semibold">{{ __('app.modules.communications.name') }}</span> - {{ __('app.common.show_data') }}</h4>
				<ul class="breadcrumb position-right">
					<li><a href="{{ URL::route('dashboard') }}">{{ __('app.common.home') }}</a></li>
					<li><a href="{{ URL::route('comunicaciones.index') }}">{{ __('app.modules.communications.name') }}</a></li>
					<li class="active">{{ __('app.modules.communications.data') }}</li>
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
			<h5 class="panel-title">{{ __('app.modules.communications.data') }}</h5>
		</div>
	</div>
    <form action="{{ route('comunicaciones.destroy', $comunicacion->id) }}" method="post" id="form-eliminar-comunicacion" onsubmit="return confirm('{{ __('app.modules.communications.confirm_delete') }}')">
						@method('DELETE')
						@csrf
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover table-lg">
            <tbody>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.order') }}:</b></td>
                    <td>{{ $comunicacion->order }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.office_number') }}:</b></td>
                    <td>{{ $comunicacion->office_number }}</td>
                </tr>
                <tr>
                     @php $separarFecha =  explode('-', $comunicacion->date); @endphp
                     @php $fechaNormal=  $separarFecha[2].'/'.$separarFecha[1].'/'.$separarFecha[0]; @endphp
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.date') }}:</b></td>
                    <td>{{ $fechaNormal }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.from') }}:</b></td>
                    <td>{{ $comunicacion->from }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.to') }}:</b></td>
                    <td>{{ $comunicacion->to }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.subject') }}:</b></td>
                    <td>{{ $comunicacion->subject }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.actions') }}:</b></td>
                    <td>
                        <a href="{{ URL::route('comunicaciones.edit', $comunicacion->id) }}" class="tooltip-success editar" data-rel="tooltip" objeto="{{$comunicacion->id}}" style="text-decoration:none;">
                            <span class="btn btn-success"> 
                                <i class="icon-pencil7"> {{ __('app.common.edit') }}</i> 
                            </span>
                        </a>
                        &nbsp;
                        <a href="javascript:{}" class="tooltip-error borrar" data-rel="tooltip" objeto="{{$comunicacion->id}}" style="text-decoration:none;" onclick="return confirmSubmit(document.forms['form-eliminar-comunicacion'], '{{ __('app.modules.communications.confirm_delete') }}');">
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