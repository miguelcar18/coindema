<html xml:lang="{{ str_replace('_', '-', app()->getLocale()) }}" xmlns="http://www.w3.org/1999/xhtml" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta http-equiv="content-type" content="text/html; charset=UTF-8">
        <title>{{ __('app.pdf.result_title_inventory') }}</title>
        <link href="{{ asset('assets/images/favicon.ico') }}" rel="shortcut icon">
        <link rel="stylesheet" href="{{ asset('assets/css/pdf.css') }}">
    </head>
    <body marginwidth="0" marginheight="0">
        <div id="header">
            <table cellpadding="0" cellspacing="0" border="0" class="header" width="100%"s>
                <tbody>
                    <tr>
                        <td style="width:20%" align="center">
                            <img src="{{ asset('assets/images/logo_udo.jpg') }}" width="100px" height="auto">
                        </td>
                        <td style="width:80%; margin-left: 0.5em;">
                            <b>{{ __('app.pdf.institution') }}</b>
                            <br>
                            <b>{{ __('app.pdf.nucleus') }}</b>
                            <br>
                            <b>{{ __('app.pdf.coordination') }}</b>
                            <br>
                            <b>{{ __('app.pdf.city') }}</b>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center; font-size:18px; padding: 10px 0 0 0;" colspan="2">
                            @if($producto == "" && $modelo == "" && $marca == "" && $cantidad == "" && $serial == "" && $departamento == "")
                                <b>{{ __('app.pdf.list_total_inventory') }}</b><br><b style="visibility: hidden;">( Producto: equipos, Modelo: modelo, Marca: marca, Serial: serial, Departamento: Almacén )</b>
                            @else
                            <b>{{ __('app.pdf.list_inventory') }} <br>(
                                @if($producto != "")
                                    {{ __('app.fields.product') }}: {{ $producto }},
                                @endif 
                                @if($modelo != "")
                                    {{ __('app.fields.model') }}: {{ $modelo }}, 
                                @endif
                                @if($marca != "")
                                    {{ __('app.fields.brand') }}: {{ $marca }}, 
                                @endif
                                @if($cantidad != "")
                                    {{ __('app.fields.quantity') }}: {{ $cantidad }}, 
                                @endif
                                @if($serial != "")
                                    {{ __('app.fields.serial') }}: {{ $serial }}, 
                                @endif
                                @if($departamento != "")
                                    {{ __('app.fields.department') }}: {{ $nombreDep }}
                                @endif
                            )</b>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: right; font-size:14px" colspan="2">
                            {{ __('app.pdf.date') }}: {{ date("d/m/Y") }}<br>
                        </td>
                    </tr>
                </tbody>
            </table>
            <table cellpadding="2" cellspacing="0" border="0" width="100%">
                <thead>
                    <tr style="background-color: #6699ff; color: white; border: 1px solid black">
                        <th style="width: 13%;">{{ __('app.fields.product') }}</th>
                        <th style="width: 15%;">{{ __('app.fields.model') }}</th>
                        <th style="width: 15%;">{{ __('app.fields.brand') }}</th>
                        <th style="width: 10%;">{{ __('app.fields.quantity') }}</th>
                        <th style="width: 15%;">{{ __('app.fields.serial') }}</th>
                        <th style="width: 32%;">{{ __('app.fields.department') }}</th>
                    </tr>
                </thead>
            </table>
        </div>
        <div id="footer">
            <div class="page-number"></div>
        </div>
        <table cellpadding="2" cellspacing="0" border="0" width="100%">
            <tbody>
                @foreach($inventarios as $inventario)
                <tr>
                    <td style="width: 13%">
                        {{ ucwords(strtolower($inventario->producto)) }}
                    </td>
                    <td style="width: 15%">
                        {{ $inventario->modelo }}
                    </td>
                    <td style="width: 15%">
                        {{ $inventario->marca }}
                    </td>
                    <td style="width: 10%" align="right">
                        {{ $inventario->cantidad }}
                    </td>
                    <td style="width: 15%">
                        {{ $inventario->serial }}
                    </td>
                    <td style="width: 32%">
                        {{ $inventario->department->nombre }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </body>
</html>