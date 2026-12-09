<html xml:lang="{{ str_replace('_', '-', app()->getLocale()) }}" xmlns="http://www.w3.org/1999/xhtml" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta http-equiv="content-type" content="text/html; charset=UTF-8">
        <title>{{ __('app.pdf.result_title_permits') }}</title>
        <link href="{{ asset('assets/images/favicon.ico') }}" rel="shortcut icon">
        <link rel="stylesheet" href="{{ asset('assets/css/pdf.css') }}">
    </head>
    <body marginwidth="0" marginheight="0">
        <div id="header">
            <table cellpadding="0" cellspacing="0" border="0" class="header" width="100%"s>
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
                            @if($tipo_permiso == "" && $desde == "" && $hasta == "" && $suplente == "" && $aprobacion == "")
                            <b>{{ __('app.pdf.list_total_permits') }}</b><br><br>
                            @else
                            <b>{{ __('app.pdf.list_permits') }} <br>(
                                @if($tipo_permiso != "")
                                    {{ __('app.fields.permit_type') }}: {{ $tipo_permiso }},
                                @endif 
                                @if($desde != "")
                                    {{--*/ $separarDesde =  explode('-', $desde) /*--}}
                                    {{--*/ $fechaDesde=  $separarDesde[2].'/'.$separarDesde[1].'/'.$separarDesde[0] /*--}}
                                    {{ __('app.fields.since') }} {{ $fechaDesde }}, 
                                @endif
                                @if($hasta != "")
                                    {{--*/ $separarHasta =  explode('-', $hasta) /*--}}
                                    {{--*/ $fechaHasta=  $separarHasta[2].'/'.$separarHasta[1].'/'.$separarHasta[0] /*--}}
                                    {{ __('app.fields.until') }} {{ $fechaHasta }}, 
                                @endif
                                @if($suplente != "")
                                    @if($suplente == 1)
                                        {{ __('app.status.with_substitutes') }}
                                    @elseif($suplente == 0)
                                        {{ __('app.status.without_substitutes') }}
                                    @endif
                                @endif
                                @if($aprobacion != "")
                                    @if($aprobacion == 1)
                                        {{ __('app.status.approved_plural') }}
                                    @elseif($aprobacion == 0)
                                        {{ __('app.status.rejected_plural') }}
                                    @endif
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
                        <th style="text-align: left; width: 12%">{{ __('app.fields.id_card') }}</th>
                        <th style="text-align: left; width: 34%">{{ __('app.fields.full_name') }}</th>
                        <th style="text-align: left; width: 18%">{{ __('app.fields.permit_type') }}</th>
                        <th style="width: 12%">{{ __('app.fields.since') }}</th>
                        <th style="width: 12%">{{ __('app.fields.until') }}</th>
                        <th style="width: 12%">{{ __('app.fields.status') }}</th>
                    </tr>
                </thead>
            </table>
        </div>
        <div id="footer">
            <div class="page-number"></div>
        </div>
        <table cellpadding="2" cellspacing="0" border="0" width="100%">
            <tbody>
                @foreach($permisos as $permiso)
                <tr>
                    <td style="width: 12%; text-align: right">
                        {{ number_format($permiso->cedula, 0, '', '.') }}
                    </td>
                    <td style="width: 34%; text-align: left;">
                        {{ ucwords(strtolower($permiso->nombre)) }}
                    </td>
                    <td style="width: 18%; text-align: center">
                        {{ $permiso->tipo_permiso }}
                    </td>
                    <td style="width: 12%; text-align: center">
                        {{--*/ $separarDesde =  explode('-', $permiso->desde) /*--}}
                        {{--*/ $fechaDesde=  $separarDesde[2].'/'.$separarDesde[1].'/'.$separarDesde[0] /*--}}
                        {{ $fechaDesde }}
                    </td>
                    <td style="width: 12%; text-align: center">
                        {{--*/ $separarHasta =  explode('-', $permiso->hasta) /*--}}
                        {{--*/ $fechaHasta=  $separarHasta[2].'/'.$separarHasta[1].'/'.$separarHasta[0] /*--}}
                        {{ $fechaHasta }}
                    </td>
                    <td style="width: 12%; text-align: center">
                        @if($permiso->aprobacion == 1)
                            {{ __('app.status.approved') }}
                        @elseif($permiso->aprobacion == 0)
                            {{ __('app.status.rejected') }}
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </body>
</html>