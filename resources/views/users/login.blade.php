<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta name="author" content="Miguel Carmona">
		<title>{{ __('app.login.title') }}</title>
		<link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}" />
		<!-- Global stylesheets -->
		<link href="https://fonts.googleapis.com/css?family=Roboto:400,300,100,500,700,900" rel="stylesheet" type="text/css">
		<link href="{{ asset('assets/css/icons/icomoon/styles.css') }}" rel="stylesheet" type="text/css">
		<link href="{{ asset('assets/css/bootstrap.css') }}" rel="stylesheet" type="text/css">
		<link href="{{ asset('assets/css/core.css') }}" rel="stylesheet" type="text/css">
		<link href="{{ asset('assets/css/components.css') }}" rel="stylesheet" type="text/css">
		<link href="{{ asset('assets/css/colors.css') }}" rel="stylesheet" type="text/css">
		<!-- /global stylesheets -->
	</head>
	<body>
		<!-- Page container -->
		<div class="page-container login-container">
			<!-- Page content -->
			<div class="page-content">
				<!-- Main content -->
				<div class="content-wrapper">
					<!-- Content area -->
					<div class="content">
						<!-- Simple login form -->
						<form action="{{ route('login.store') }}" method="post" id="loginForm" name="loginForm" class="form-validate">
						@csrf
							<div class="panel panel-body login-form">
								<div class="text-center">
									<img src="{{ asset('assets/images/logo_udo.svg') }}" width="150px" height="auto">
									<h5 class="content-group">{{ __('app.login.title') }}<small class="display-block">{{ __('app.login.subtitle') }}</small></h5>
								</div>
								<div id="respuesta"></div>
								<div class="form-group has-feedback has-feedback-left">
									<input type="text" name="username" value="{{ old('username') }}" class="form-control" required>
									<div class="form-control-feedback">
										<i class="icon-user text-muted"></i>
									</div>
								</div>
								<div class="form-group has-feedback has-feedback-left">
									<input type="password" name="password" class="form-control" required>
									<div class="form-control-feedback">
										<i class="icon-lock2 text-muted"></i>
									</div>
								</div>
								<div class="form-group">
									<button id="loginButton" type="submit">{{ __('app.login.button') }} <i class="icon-circle-right2 position-right"></i></button>
								</div>
								{{--
								<div class="text-center">
									<a href="password/email">¿Olvidó su contraseña?</a>
								</div>
								--}}
							</div>
						</form>
						<!-- /simple login form -->
						<!-- Footer -->
						<div class="footer text-muted">
							{{ __('app.footer') }}
						</div>
						<!-- /footer -->
					</div>
					<!-- /content area -->
				</div>
				<!-- /main content -->
			</div>
			<!-- /page content -->
		</div>
		<!-- /page container -->
	</body>
	<!-- Core JS files -->
	<script type="text/javascript" src="{{ asset('assets/js/plugins/loaders/pace.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/js/core/libraries/jquery.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/js/core/libraries/bootstrap.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/js/plugins/loaders/blockui.min.js') }}"></script>
	<!-- /core JS files -->
	<!-- Theme JS files -->
	<script type="text/javascript" src="{{ asset('assets/js/plugins/forms/validation/validate.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/js/plugins/forms/styling/uniform.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/js/core/app.js') }}"></script>
	<script type="text/javascript">
		window.Lang = @json(__('js'));
		window.LoginRedirect = @json(route('dashboard'));
	</script>
	<script type="text/javascript" src="{{ asset('assets/js/pages/login_validation.js') }}"></script>
	<!-- /theme JS files -->
</html>