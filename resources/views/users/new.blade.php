@extends('layouts.base')

@section('titulo') {{ __('app.modules.users.add') }} @stop

@section('cabecera-contenido')
	<!-- Page header -->
	<div class="page-header">
		<!-- Header content -->
		<div class="page-header-content">
			<div class="page-title">
				<h4><span class="text-semibold">{{ __('app.modules.users.name') }}</span> - {{ __('app.modules.users.add') }}</h4>
				<ul class="breadcrumb position-right">
					<li><a href="{{ URL::route('dashboard') }}">{{ __('app.common.home') }}</a></li>
					<li><a href="{{ URL::route('users.index') }}">{{ __('app.modules.users.name') }}</a></li>
					<li class="active">{{ __('app.modules.users.add') }}</li>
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
		<div class="col-lg-8 col-lg-offset-2">
			<div class="tabbable">
				<div class="tab-content">
					@if(Auth::user()->rol == 1) 
						<div class="tab-pane fade active in" id="editar_perfil">
							<!-- Profile info -->
							<div class="panel panel-flat">
								<div class="panel-heading">
									<h6 class="panel-title">{{ __('app.modules.users.add') }}</h6>
								</div>
								<div class="panel-body">
									<form action="{{ route('users.store') }}" method="post" enctype="multipart/form-data" class="form-validate-general" id="addUserForm">
						@csrf
										@include('users.form.createForm')
										<div class="text-right">
									    	<button class="btn btn-primary">{{ __('app.common.add') }} <i class="icon-arrow-right14 position-right"></i></button>
									    </div>
									</form>
								</div>
							</div>
							<!-- /profile info -->
						</div>
					@endif
				</div>
			</div>
		</div>
	</div>
	<!-- /user profile -->
@stop