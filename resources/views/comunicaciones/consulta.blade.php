@extends('layouts.base')

@section('titulo') Consulta de comunicaciones @stop

@section('cabecera-contenido')
    <!-- Page header -->
    <div class="page-header">
        <!-- Header content -->
        <div class="page-header-content">
            <div class="page-title">
                <h4><span class="text-semibold">Comunicaciones</span> - Consultar comunicaciones</h4>
                <ul class="breadcrumb position-right">
                    <li><a href="{{ URL::route('dashboard') }}">Inicio</a></li>
                    <li><a href="{{ URL::route('comunicaciones.index') }}">Comunicaciones</a></li>
                    <li class="active">Consultar comunicaciones</li>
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
                    <h6 class="panel-title">Consultar registro de comunicaciones</h6>
                </div>
                <div class="panel-body">
                    <form action="{{ route('comunicaciones.resultados') }}" method="post" class="form-validate-general" id="comunicacionConsultaForm">
						@csrf
                        @include('comunicaciones.form.comunicacionConsultaForm')
                        <div class="text-right">
                            <button class="btn btn-primary" data="1" id="submit"><i class="icon-search4 position-right"></i> Buscar</button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- /profile info -->
        </div>
    </div>
    <!-- /user profile -->
@stop