<html xml:lang="{{ str_replace('_', '-', app()->getLocale()) }}" xmlns="http://www.w3.org/1999/xhtml" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta http-equiv="content-type" content="text/html; charset=UTF-8">
        <title>{{ __('app.pdf.result_title_communications') }}</title>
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
                            @if($orden == "" && $fecha == "" && $numero_oficio == "" && $de == "" && $para == "" && $asunto == "")
                                <b>{{ __('app.pdf.list_total_communications') }}</b><br><br>
                            @else
                            <b>{{ __('app.pdf.list_communications') }} <br>(
                                @if($orden != "")
                                    {{ __('app.fields.order') }}: {{ $orden }},
                                @endif 
                                @if($fecha != "")
                                    {{--*/ $separar =  explode('-', $fecha) /*--}}
                                    {{--*/ $fecham=  $separar[2].'/'.$separar[1].'/'.$separar[0] /*--}}
                                    {{ __('app.fields.date') }}: {{ $fecham }}, 
                                @endif
                                @if($numero_oficio != "")
                                    {{ __('app.fields.office_number') }}: {{ $numero_oficio }}, 
                                @endif
                                @if($de != "")
                                    {{ __('app.fields.from') }} {{ $de }}
                                @endif
                                @if($para != "")
                                    {{ __('app.fields.to') }} {{ $para }}
                                @endif
                                @if($asunto != "")
                                    {{ __('app.fields.subject') }} {{ $asunto }}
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
                        <th align="left" style="width: 16%">{{ __('app.fields.order') }}</th>
                        <th align="left" style="width: 16%">{{ __('app.fields.date') }}</th>
                        <th align="left" style="width: 16%">{{ __('app.fields.office_number') }}</th>
                        <th align="left" style="width: 16%">{{ __('app.fields.from') }}</th>
                        <th align="left" style="width: 16%">{{ __('app.fields.to') }}</th>
                        <th align="left" style="width: 20%">{{ __('app.fields.subject') }}</th>
                    </tr>
                </thead>
            </table>
        </div>
        <div id="footer">
            <div class="page-number"></div>
        </div>
        <table cellpadding="2" cellspacing="0" border="0" width="100%">
            <tbody>
                @foreach($comunicaciones as $comunicacion)
                <tr>
                    <td style="width: 16%">
                        {{ ucwords(strtolower($comunicacion->orden)) }}
                    </td>
                    <td style="width: 16%">
                        {{--*/ $separar =  explode('-', $comunicacion->fecha) /*--}}
                        {{--*/ $fecha=  $separar[2].'/'.$separar[1].'/'.$separar[0] /*--}}
                        {{ $fecha }}
                    </td>
                    <td style="width: 16%">
                        {{ $comunicacion->numero_oficio }}
                    </td>
                    <td style="width: 16%">
                        {{ $comunicacion->de }}
                    </td>
                    <td style="width: 16%">
                        {{ $comunicacion->para }}
                    </td>
                    <td style="width: 20%">
                        {{ $comunicacion->asunto }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </body>
</html>