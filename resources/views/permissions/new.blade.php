@extends('layouts.base')

@section('titulo') {{ __('app.modules.permissions.add') }} @stop

@section('cabecera-contenido')
	<!-- Page header -->
	<div class="page-header">
		<!-- Header content -->
		<div class="page-header-content">
			<div class="page-title">
				<h4><span class="text-semibold">{{ __('app.modules.permissions.name') }}</span> - {{ __('app.modules.permissions.add') }}</h4>
				<ul class="breadcrumb position-right">
					<li><a href="{{ URL::route('dashboard') }}">{{ __('app.common.home') }}</a></li>
					<li><a href="{{ URL::route('permissions.index') }}">{{ __('app.modules.permissions.name') }}</a></li>
					<li class="active">{{ __('app.modules.permissions.add') }}</li>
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
					<h6 class="panel-title">{{ __('app.modules.permissions.add') }}</h6>
				</div>
				<div class="panel-body">
					<form action="{{ route('permissions.store') }}" method="post" class="form-validate-general" id="permissionForm">
						@csrf
						@include('permissions.form.permissionForm')
						<div class="text-right">
					    	<button class="btn btn-primary" data="1" id="submit">{{ __('app.common.add') }} <i class="icon-arrow-right14 position-right"></i></button>
					    </div>
					</form>
				</div>
			</div>
			<!-- /profile info -->
		</div>
	</div>
	<!-- /user profile -->
@stop