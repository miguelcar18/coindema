@extends('layouts.base')

@section('titulo') {{ __('app.modules.inventory.query') }} @stop

@section('cabecera-contenido')
    <!-- Page header -->
    <div class="page-header">
        <!-- Header content -->
        <div class="page-header-content">
            <div class="page-title">
                <h4><span class="text-semibold">{{ __('app.modules.inventory.name') }}</span> - {{ __('app.modules.inventory.query') }}</h4>
                <ul class="breadcrumb position-right">
                    <li><a href="{{ URL::route('dashboard') }}">{{ __('app.common.home') }}</a></li>
                    <li><a href="{{ URL::route('inventarios.index') }}">{{ __('app.modules.inventory.name') }}</a></li>
                    <li class="active">{{ __('app.modules.inventory.query') }}</li>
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
                    <h6 class="panel-title">{{ __('app.modules.inventory.query_title') }}</h6>
                </div>
                <div class="panel-body">
                    <form action="{{ route('inventarios.resultados') }}" method="post" class="form-validate-general" id="inventarioConsultaForm">
						@csrf
                        @include('inventarios.form.inventarioConsultaForm')
                        <div class="text-right">
                            <button class="btn btn-primary" data="1" id="submit"><i class="icon-search4 position-right"></i> {{ __('app.common.search') }}</button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- /profile info -->
        </div>
    </div>
    <!-- /user profile -->
@stop