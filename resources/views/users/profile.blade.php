@extends('layouts.base')

@section('titulo') {{ __('app.common.my_profile') }} @stop

@section('cabecera-contenido')
	<!-- Page header -->
	<div class="page-header">
		<!-- Header content -->
		<div class="page-header-content">
			<div class="page-title">
				<h4><span class="text-semibold">{{ __('app.modules.users.name') }}</span> - {{ __('app.common.my_profile') }}</h4>
				<ul class="breadcrumb position-right">
					<li><a href="{{ URL::route('dashboard') }}">{{ __('app.common.home') }}</a></li>
					<li><a href="{{ URL::route('users.index') }}">{{ __('app.modules.users.name') }}</a></li>
					<li class="active">{{ __('app.common.my_profile') }}</li>
				</ul>
			</div>
		</div>
		<!-- /header content -->
		<!-- Toolbar -->
		<div class="navbar navbar-default navbar-component navbar-xs">
			<ul class="nav navbar-nav visible-xs-block">
				<li class="full-width text-center"><a data-toggle="collapse" data-target="#navbar-filter"><i class="icon-menu7"></i></a></li>
			</ul>
			<div class="navbar-collapse collapse" id="navbar-filter">
				<ul class="nav navbar-nav element-active-slate-400">
					@if(Auth::user()->rol == 1 || Auth::user()->id == $id)        
						<li class="active"><a href="#mostrar_perfil" data-toggle="tab"><i class="icon-user-check position-left"></i> {{ __('app.common.my_data') }}</a></li>
						<li><a href="#editar_perfil" data-toggle="tab"><i class="icon-pencil7 position-left"></i> {{ __('app.common.edit_data') }}</a></li>
					@endif
					@if(Auth::user()->id == $id)
						<li><a href="#change_password" data-toggle="tab"><i class="icon-lock2 position-left"></i> {{ __('app.common.change_password') }}</a></li>
					@endif
				</ul>
			</div>
		</div>
		<!-- /toolbar -->
	</div>
	<!-- /page header -->
@stop
@section('contenido')
	<!-- User profile -->
	<div class="row">
		<div class="col-lg-8 col-lg-offset-2">
			<div class="tabbable">
				<div class="tab-content">
					@if(Auth::user()->rol == 1 || Auth::user()->id == $id) 
						<div class="tab-pane fade active in" id="mostrar_perfil">
							<!-- User thumbnail -->
							<div class="thumbnail">
								<div class="thumb thumb-rounded thumb-slide">
									@if($user->path == '')
			                            <img src="{{ asset('assets/images/placeholder.jpg') }}" alt="" width="50px" height="auto">
			                        @else
			                        	<img src="{{ asset('uploads/users/'.$user->path) }}" alt="" width="50px" height="auto">
			                        @endif
								</div>
						    	<div class="caption text-center">
						    		<h6 class="text-semibold no-margin">	{{ $user->name }} 
						    			<small class="display-block">
						    				@if($user->rol == 1)
				                                {{ __('app.common.administrator') }}
				                            @elseif($user->rol == 0)
				                                {{ __('app.common.user') }}
				                            @endif		
						    			</small>
					    			</h6>
						    	</div>
					    	</div>
					    	<!-- /user thumbnail -->
							<!-- Navigation -->
					    	<div class="panel panel-flat">
								<div class="panel-heading">
									<h6 class="panel-title">{{ __('app.modules.users.data') }}</h6>
								</div>
								<div class="list-group list-group-borderless no-padding-top">
									<p class="list-group-item"><i class="icon-vcard"></i> {{ $user->username }}</p>
									<p class="list-group-item"><i class="icon-user"></i> {{ $user->name }}</p>
									<p class="list-group-item"><i class="icon-mail5"></i> {{ $user->email }}</p>
									<p class="list-group-item">
										<i class="icon-medal"></i> 
										@if($user->rol == 1)
			                                {{ __('app.common.administrator') }}
			                            @elseif($user->rol == 0)
			                                {{ __('app.common.user') }}
			                            @endif
									</p>
									@if($user->details != "")
										<p class="list-group-item"><i class="icon-bubble-lines4"></i> {{ $user->details }}</p>
									@endif
								</div>
							</div>
							<!-- /navigation -->
						</div>
						<div class="tab-pane fade" id="editar_perfil">
							<!-- Profile info -->
							<div class="panel panel-flat">
								<div class="panel-heading">
									<h6 class="panel-title">{{ __('app.common.edit_profile') }}</h6>
								</div>
								<div class="panel-body">
									<form action="{{ route('users.update', $user->id) }}" method="post" enctype="multipart/form-data" class="form-validate-general">
						@method('PUT')
						@csrf
										@include('users.form.editForm')
										<div class="text-right">
									    	<button class="btn btn-primary">{{ __('app.common.update') }} <i class="icon-arrow-right14 position-right"></i></button>
									    </div>
									</form>
								</div>
							</div>
							<!-- /profile info -->
						</div>
					@endif
					@if(Auth::user()->id == $id) 
						<div class="tab-pane fade" id="change_password">
							<!-- Account settings -->
							<div class="panel panel-flat">
								<div class="panel-heading">
									<h6 class="panel-title">{{ __('app.common.change_password') }}</h6>
								</div>
								<div class="panel-body">
									<form action="{{ route('change_password_post') }}" method="post" class="form-validate-general" id="passwordForm">
						@csrf
										<div class="form-group">
											<div class="row">
												<div class="col-md-6">
													<label>{{ __('app.fields.username') }}</label>
													<input type="text" name="readUsername" value="{{ old('readUsername', $user->username) }}" class="form-control" readonly>
												</div>
												<div class="col-md-6">
													<label>{{ __('app.fields.current_password') }} <span class="text-danger">*</span></label>
													<input type="password" name="password_actual" class="form-control" placeholder="{{ __('app.fields.current_password') }}" required>
												</div>
											</div>
										</div>
										<div class="form-group">
											<div class="row">
												<div class="col-md-6">
													<label>{{ __('app.fields.new_password') }} <span class="text-danger">*</span></label>
													<input type="password" name="password" class="form-control" placeholder="{{ __('app.fields.new_password') }}" required>
												</div>
												<div class="col-md-6">
													<label>{{ __('app.fields.repeat_new_password') }} <span class="text-danger">*</span></label>
													<input type="password" name="password_confirmation" class="form-control" placeholder="{{ __('app.fields.repeat_password') }}" required id="password_confirmation">
												</div>
											</div>
										</div>
				                        <div class="text-right">
				                        	<button class="btn btn-primary">{{ __('app.common.update') }} <i class="icon-arrow-right14 position-right"></i></button>
				                        </div>
			                        </form>
								</div>
							</div>
							<!-- /account settings -->
						</div>
					@endif
				</div>
			</div>
		</div>
	</div>
	<!-- /user profile -->
@stop