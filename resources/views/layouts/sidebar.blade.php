<!-- Main sidebar -->
<div class="sidebar sidebar-main">
	<div class="sidebar-content">
		<!-- User menu -->
		<div class="sidebar-user">
			<div class="category-content">
				<div class="media">
					<a href="#" class="media-left">
						@if(Auth::user()->path == '')
	                        <img src="{{ asset('assets/images/placeholder.jpg') }}" alt="">
	                    @else
	                    	<img src="{{ asset('uploads/users/'.Auth::user()->path) }}"/>
	                    @endif
					</a>
					<div class="media-body">
						<span class="media-heading text-semibold">{{ Auth::user()->name }}</span>
						<div class="text-size-mini text-muted">
							<i class="icon-medal text-size-small"></i>
							@if(Auth::user()->rol == 1)
                                {!! __('app.common.administrator') !!}
                            @elseif(Auth::user()->rol == 0)
                                {!! __('app.common.user') !!}
                            @endif
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- /user menu -->
		<!-- Main navigation -->
		<div class="sidebar-category sidebar-category-visible">
			<div class="category-content no-padding">
				<ul class="navigation navigation-main navigation-accordion">
					<li class="navigation-header">{!! __('app.common.main_menu') !!} <i class="icon-menu" title="{{ __('app.common.main_menu') }}"></i></li>
					<li @if(Route::getCurrentRoute()->getName() == 'dashboard') class="active" @endif>
						<a href="{{ URL::route('dashboard') }}"><i class="icon-home4"></i> {!! __('app.common.home') !!}</a>
					</li>
					<li>
						<a href="#"><i class="icon-office"></i> {!! __('app.modules.departments.name') !!}</a>
						<ul>
							<li @if(Route::getCurrentRoute()->getName() == 'departamentos.index' or Route::getCurrentRoute()->getName() == 'departamentos.show' or Route::getCurrentRoute()->getName() == 'departamentos.edit') class="active" @endif>
								<a href="{{ URL::route('departamentos.index') }}">{!! __('app.modules.departments.list') !!}</a>
							</li>
							<li @if(Route::getCurrentRoute()->getName() == 'departamentos.create') class="active" @endif>
								<a href="{{ URL::route('departamentos.create') }}">{!! __('app.modules.departments.add') !!}</a>
							</li>
						</ul>
					</li>
					<li>
						<a href="#"><i class="icon-package"></i> {!! __('app.modules.inventory.name') !!}</a>
						<ul>
							<li @if(Route::getCurrentRoute()->getName() == 'inventarios.index' or Route::getCurrentRoute()->getName() == 'inventarios.show' or Route::getCurrentRoute()->getName() == 'inventarios.edit') class="active" @endif>
								<a href="{{ URL::route('inventarios.index') }}">{!! __('app.common.list') !!}</a>
							</li>
							<li @if(Route::getCurrentRoute()->getName() == 'inventarios.create') class="active" @endif>
								<a href="{{ URL::route('inventarios.create') }}">{!! __('app.modules.inventory.add') !!}</a>
							</li>
							<li @if(Route::getCurrentRoute()->getName() == 'inventarios.consulta' or Route::getCurrentRoute()->getName() == 'inventarios.resultados') class="active" @endif>
								<a href="{{ URL::route('inventarios.consulta') }}">{!! __('app.common.query') !!}</a>
							</li>
						</ul>
					</li>
					<li>
						<a href="#"><i class="icon-car"></i> {!! __('app.modules.vehicles.name') !!}</a>
						<ul>
							<li @if(Route::getCurrentRoute()->getName() == 'vehiculos.index' or Route::getCurrentRoute()->getName() == 'vehiculos.show' or Route::getCurrentRoute()->getName() == 'vehiculos.edit') class="active" @endif>
								<a href="{{ URL::route('vehiculos.index') }}">{!! __('app.modules.vehicles.list') !!}</a>
							</li>
							<li @if(Route::getCurrentRoute()->getName() == 'vehiculos.create') class="active" @endif>
								<a href="{{ URL::route('vehiculos.create') }}">{!! __('app.modules.vehicles.add') !!}</a>
							</li>
							<li @if(Route::getCurrentRoute()->getName() == 'vehiculos.consulta' or Route::getCurrentRoute()->getName() == 'vehiculos.resultados') class="active" @endif>
								<a href="{{ URL::route('vehiculos.consulta') }}">{!! __('app.common.query') !!}</a>
							</li>
						</ul>
					</li>
					<li>
						<a href="#"><i class="icon-archive"></i> {!! __('app.modules.communications.name') !!}</a>
						<ul>
							<li @if(Route::getCurrentRoute()->getName() == 'comunicaciones.index' or Route::getCurrentRoute()->getName() == 'comunicaciones.show' or Route::getCurrentRoute()->getName() == 'comunicaciones.edit') class="active" @endif>
								<a href="{{ URL::route('comunicaciones.index') }}">{!! __('app.modules.communications.list') !!}</a>
							</li>
							<li @if(Route::getCurrentRoute()->getName() == 'comunicaciones.create') class="active" @endif>
								<a href="{{ URL::route('comunicaciones.create') }}">{!! __('app.modules.communications.add') !!}</a>
							</li>
							<li @if(Route::getCurrentRoute()->getName() == 'comunicaciones.consulta' or Route::getCurrentRoute()->getName() == 'comunicaciones.resultados') class="active" @endif>
								<a href="{{ URL::route('comunicaciones.consulta') }}">{!! __('app.common.query') !!}</a>
							</li>
						</ul>
					</li>
					<li>
						<a href="#"><i class="icon-bookmark4"></i> {!! __('app.modules.permissions.name') !!}</a>
						<ul>
							<li @if(Route::getCurrentRoute()->getName() == 'permissions.index' or Route::getCurrentRoute()->getName() == 'permissions.show' or Route::getCurrentRoute()->getName() == 'permissions.edit') class="active" @endif>
								<a href="{{ URL::route('permissions.index') }}">{!! __('app.modules.permissions.list') !!}</a>
							</li>
							<li @if(Route::getCurrentRoute()->getName() == 'permissions.create') class="active" @endif>
								<a href="{{ URL::route('permissions.create') }}">{!! __('app.modules.permissions.add') !!}</a>
							</li>
							<li @if(Route::getCurrentRoute()->getName() == 'permissions.query' or Route::getCurrentRoute()->getName() == 'permissions.results') class="active" @endif>
								<a href="{{ URL::route('permissions.query') }}">{!! __('app.common.query') !!}</a>
							</li>
						</ul>
					</li>
					@if(Auth::user()->rol == 1)
					<li>
						<a href="#"><i class="icon-users4"></i> {!! __('app.modules.users.name') !!}</a>
						<ul>
							<li @if(Route::getCurrentRoute()->getName() == 'users.index' or Route::getCurrentRoute()->getName() == 'users.show' or Route::getCurrentRoute()->getName() == 'users.edit') class="active" @endif>
								<a href="{{ URL::route('users.index') }}">{!! __('app.modules.users.list') !!}</a>
							</li>
							<li @if(Route::getCurrentRoute()->getName() == 'users.create') class="active" @endif>
								<a href="{{ URL::route('users.create') }}">{!! __('app.modules.users.add') !!}</a>
							</li>
						</ul>
					</li>
					@endif
				</ul>
			</div>
		</div>
		<!-- /main navigation -->

	</div>
</div>
<!-- /main sidebar -->