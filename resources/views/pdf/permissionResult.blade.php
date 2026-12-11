<html xml:lang="{{ str_replace('_', '-', app()->getLocale()) }}" xmlns="http://www.w3.org/1999/xhtml" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta http-equiv="content-type" content="text/html; charset=UTF-8">
        <title>{{ __('app.pdf.result_title_permissions') }}</title>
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
                            @if($permission_type == "" && $since == "" && $until == "" && $substitute == "" && $approval == "")
                            <b>{{ __('app.pdf.list_total_permissions') }}</b><br><br>
                            @else
                            <b>{{ __('app.pdf.list_permissions') }} <br>(
                                @if($permission_type != "")
                                    {{ __('app.fields.permission_type') }}: {{ $permission_type }},
                                @endif 
                                @if($since != "")
                                     @php $separarDesde =  explode('-', $since); @endphp
                                     @php $fechaDesde=  $separarDesde[2].'/'.$separarDesde[1].'/'.$separarDesde[0]; @endphp
                                    {{ __('app.fields.since') }} {{ $fechaDesde }}, 
                                @endif
                                @if($until != "")
                                     @php $separarHasta =  explode('-', $until); @endphp
                                     @php $fechaHasta=  $separarHasta[2].'/'.$separarHasta[1].'/'.$separarHasta[0]; @endphp
                                    {{ __('app.fields.until') }} {{ $fechaHasta }}, 
                                @endif
                                @if($substitute != "")
                                    @if($substitute == 1)
                                        {{ __('app.status.with_substitutes') }}
                                    @elseif($substitute == 0)
                                        {{ __('app.status.without_substitutes') }}
                                    @endif
                                @endif
                                @if($approval != "")
                                    @if($approval == 1)
                                        {{ __('app.status.approved_plural') }}
                                    @elseif($approval == 0)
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
                        <th style="text-align: left; width: 18%">{{ __('app.fields.permission_type') }}</th>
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
                @foreach($permissions as $permission)
                <tr>
                    <td style="width: 12%; text-align: right">
                        {{ number_format($permission->id_card, 0, '', '.') }}
                    </td>
                    <td style="width: 34%; text-align: left;">
                        {{ ucwords(strtolower($permission->name)) }}
                    </td>
                    <td style="width: 18%; text-align: center">
                        {{ $permission->permission_type }}
                    </td>
                    <td style="width: 12%; text-align: center">
                         @php $separarDesde =  explode('-', $permission->since); @endphp
                         @php $fechaDesde=  $separarDesde[2].'/'.$separarDesde[1].'/'.$separarDesde[0]; @endphp
                        {{ $fechaDesde }}
                    </td>
                    <td style="width: 12%; text-align: center">
                         @php $separarHasta =  explode('-', $permission->until); @endphp
                         @php $fechaHasta=  $separarHasta[2].'/'.$separarHasta[1].'/'.$separarHasta[0]; @endphp
                        {{ $fechaHasta }}
                    </td>
                    <td style="width: 12%; text-align: center">
                        @if($permission->approval == 1)
                            {{ __('app.status.approved') }}
                        @elseif($permission->approval == 0)
                            {{ __('app.status.rejected') }}
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </body>
</html>