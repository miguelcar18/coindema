<html xml:lang="{{ str_replace('_', '-', app()->getLocale()) }}" xmlns="http://www.w3.org/1999/xhtml" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta http-equiv="content-type" content="text/html; charset=UTF-8">
        <title>{{ __('app.pdf.result_title_vehicles') }}</title>
        <link href="{{ asset('assets/images/favicon.ico') }}" rel="shortcut icon">
        <link rel="stylesheet" href="{{ asset('assets/css/pdf.css') }}">
    </head>
    <body marginwidth="0" marginheight="0">
        <div id="header">
            <table cellpadding="0" cellspacing="0" border="0" class="header" width="100%">
                <tbody>
                    <tr>
                        <td style="width:20%">
                            <img src="{{ asset('assets/images/logo_udo.jpg') }}" width="100px" height="auto" style="float: right; margin: 0.5em;">
                        </td>
                        <td style="width:80%; text-align: left; margin-left: 0.5em;">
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
                            @if($unit == "" && $brand == "" && $model == "" && $plate == "" && $serial == "" && $body == "" && $engine_serial == "" && $color == "" && $department_id == "" && $status == "")
                                <b>{{ __('app.pdf.list_total_vehicles') }}</b><br><br>
                            @else
                            <b>{{ __('app.pdf.list_vehicles') }} <br>(
                                @if($unit != "")
                                    {{ __('app.fields.unit') }}: {{ $unit }},
                                @endif 
                                @if($brand != "")
                                    {{ __('app.fields.brand') }}: {{ $brand }}, 
                                @endif
                                @if($model != "")
                                    {{ __('app.fields.model') }}: {{ $model }}, 
                                @endif
                                @if($plate != "")
                                    {{ __('app.fields.plate') }}: {{ $plate }}, 
                                @endif
                                @if($color != "")
                                    {{ __('app.fields.color') }}: {{ $color }}, 
                                @endif
                                @if($department_id != "")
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
                        <th style="width: 16%;">{{ __('app.fields.unit') }}</th>
                        <th style="width: 16%;">{{ __('app.fields.brand') }}</th>
                        <th style="width: 16%;">{{ __('app.fields.model') }}</th>
                        <th style="width: 16%;">{{ __('app.fields.plate') }}</th>
                        <th style="width: 16%;">{{ __('app.fields.color') }}</th>
                        <th style="width: 20%;">{{ __('app.fields.department') }}</th>
                    </tr>
                </thead>
            </table>
        </div>
        <div id="footer">
            <div class="page-number"></div>
        </div>
        <table cellpadding="2" cellspacing="0" border="0" width="100%">
            <tbody>
                @foreach($vehiculos as $vehiculo)
                <tr>
                    <td style="width: 16%;">
                        {{ $vehiculo->unit }}
                    </td>
                    <td style="width: 16%;">
                        {{ $vehiculo->brand }}
                    </td>
                    <td style="width: 16%;">
                        {{ $vehiculo->model }}
                    </td>
                    <td style="width: 16%;">
                        {{ $vehiculo->plate }}
                    </td>
                    <td style="width: 16%;">
                        {{ $vehiculo->color }}
                    </td>
                    <td style="width: 20%;">
                        {{ $vehiculo->department->name }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </body>
</html>