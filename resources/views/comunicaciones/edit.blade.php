@extends('layouts.base')

@section('titulo') {{ __('app.modules.communications.edit') }} @stop

@section('cabecera-contenido')
	<!-- Page header -->
	<div class="page-header">
		<!-- Header content -->
		<div class="page-header-content">
			<div class="page-title">
				<h4><span class="text-semibold">{{ __('app.modules.communications.name') }}</span> - {{ __('app.modules.communications.edit') }}</h4>
				<ul class="breadcrumb position-right">
					<li><a href="{{ URL::route('dashboard') }}">{{ __('app.common.home') }}</a></li>
					<li><a href="{{ URL::route('comunicaciones.index') }}">{{ __('app.modules.communications.name') }}</a></li>
					<li class="active">{{ __('app.modules.communications.edit') }}</li>
				</ul>
			</div>
		</div>
		<!-- /header content -->
	</div>
	<!-- /page header -->
@stop
@section('contenido')
	<!-- User profile -->
	<div class="row">
		<div class="col-lg-12">
			<!-- Profile info -->
			<div class="panel panel-flat">
				<div class="panel-heading">
					<h6 class="panel-title">{{ __('app.modules.communications.edit') }}</h6>
				</div>
				<div class="panel-body">
					<form action="{{ route('comunicaciones.update', $comunicacion->id) }}" method="post" class="form-validate-general">
						@method('PUT')
						@csrf
						@include('comunicaciones.form.comunicacionForm')
						<div class="text-right">
					    	<button class="btn btn-primary" data="0" id="submit">{{ __('app.common.edit') }} <i class="icon-arrow-right14 position-right"></i></button>
					    </div>
					</form>
				</div>
			</div>
			<!-- /profile info -->
		</div>
	</div>
	<!-- /user profile -->
@stop