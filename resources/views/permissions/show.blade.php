@extends('layouts.base')

@section('titulo') {{ __('app.modules.permissions.data') }} @stop

@section('cabecera-contenido')
	<!-- Page header -->
	<div class="page-header">
		<!-- Header content -->
		<div class="page-header-content">
			<div class="page-title">
				<h4><span class="text-semibold">{{ __('app.modules.permissions.name') }}</span> - {{ __('app.common.show_data') }}</h4>
				<ul class="breadcrumb position-right">
					<li><a href="{{ URL::route('dashboard') }}">{{ __('app.common.home') }}</a></li>
					<li><a href="{{ URL::route('permissions.index') }}">{{ __('app.modules.permissions.name') }}</a></li>
					<li class="active">{{ __('app.modules.permissions.data') }}</li>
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
			<h5 class="panel-title">{{ __('app.modules.permissions.data') }}</h5>
		</div>
	</div>
    <form action="{{ route('permissions.destroy', $permission->id) }}" method="post" id="form-delete-permission" onsubmit="return confirm('{{ __('app.modules.permissions.confirm_delete') }}')">
						@method('DELETE')
						@csrf
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover table-lg">
            <tbody>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.id_card') }}:</b></td>
                    <td>{{ number_format($permission->id_card, 0, '', '.') }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.full_name') }}:</b></td>
                    <td>{{ $permission->name }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.position') }}:</b></td>
                    <td>{{ $permission->position }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.staff_type') }}:</b></td>
                    <td>{{ $permission->staff_type }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.assigned_to') }}:</b></td>
                    <td>{{ $permission->assigned_to }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.permission_type') }}:</b></td>
                    <td>{{ $permission->permission_type }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.duration') }}:</b></td>
                    <td>{{ $permission->duration }}</td>
                </tr>
                <tr>
                     @php $separarDesde =  explode('-', $permission->since); @endphp
                     @php $fechaDesde=  $separarDesde[2].'/'.$separarDesde[1].'/'.$separarDesde[0]; @endphp
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.date_from') }}:</b></td>
                    <td>{{ $fechaDesde }}</td>
                </tr>
                <tr>
                     @php $separarHasta =  explode('-', $permission->until); @endphp
                     @php $fechaHasta=  $separarHasta[2].'/'.$separarHasta[1].'/'.$separarHasta[0]; @endphp
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.date_to') }}:</b></td>
                    <td>{{ $fechaHasta }}</td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.substitute') }}:</b></td>
                    <td>
                        @if($permission->substitute == 1)
                            {{ __('app.common.yes') }}
                        @elseif($permission->substitute == 0)
                            {{ __('app.common.no') }}
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.status') }}:</b></td>
                    <td>
                        @if($permission->approval == 1)
                            {{ __('app.status.approved') }}
                        @elseif($permission->approval == 0)
                            {{ __('app.status.rejected') }}
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="col-md-3 col-sm-4"><b>{{ __('app.fields.actions') }}:</b></td>
                    <td>
                        <a href="{{ URL::route('permissions.edit', $permission->id) }}" class="tooltip-success editar" data-rel="tooltip" objeto="{{$permission->id}}" style="text-decoration:none;">
                            <span class="btn btn-success"> 
                                <i class="icon-pencil7"> {{ __('app.common.edit') }}</i> 
                            </span>
                        </a>
                        &nbsp;
                        <a href="javascript:{}" class="tooltip-error borrar" data-rel="tooltip" objeto="{{$permission->id}}" style="text-decoration:none;" onclick="return confirmSubmit(document.forms['form-delete-permission'], '{{ __('app.modules.permissions.confirm_delete') }}');">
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