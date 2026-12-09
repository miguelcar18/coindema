@extends('layouts.base')

@section('titulo') Editar registro @stop

@section('cabecera-contenido')
	<!-- Page header -->
	<div class="page-header">
		<!-- Header content -->
		<div class="page-header-content">
			<div class="page-title">
				<h4><span class="text-semibold">Inventario</span> - Editar registro</h4>
				<ul class="breadcrumb position-right">
					<li><a href="{{ URL::route('dashboard') }}">Inicio</a></li>
					<li><a href="{{ URL::route('inventarios.index') }}">Inventario</a></li>
					<li class="active">Editar registro</li>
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
					<h6 class="panel-title">Editar registro</h6>
				</div>
				<div class="panel-body">
					<form action="{{ route('inventarios.update', $inventario->id) }}" method="post" class="form-validate-general">
						@method('PUT')
						@csrf
						@include('inventarios.form.inventarioForm')
						<div class="text-right">
					    	<button class="btn btn-primary" data="0" id="submit">Editar <i class="icon-arrow-right14 position-right"></i></button>
					    </div>
					</form>
				</div>
			</div>
			<!-- /profile info -->
		</div>
	</div>
	<!-- /user profile -->
@stop