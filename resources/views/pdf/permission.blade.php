<html xml:lang="{{ str_replace('_', '-', app()->getLocale()) }}" xmlns="http://www.w3.org/1999/xhtml" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta http-equiv="content-type" content="text/html; charset=UTF-8">
        <title>{{ __('app.pdf.permission_request_title') }} No {{ $permission->id }}</title>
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
                            <b>{{ __('app.pdf.permission_request_title') }}</b>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: right; font-size:14px" colspan="2">
                            {{ __('app.pdf.date') }}: {{ date("d/m/Y") }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div id="footer">
            <div class="page-number"></div>
        </div>
        <table cellpadding="1" cellspacing="0" border="0" width="100%">
            <tbody>
                <tr>
                    <td style="border: black 1px solid" width="33%">
                        <b>{{ __('app.pdf.id_card') }}:</b><br>
                        {{ number_format($permission->id_card, 0, '', '.') }}
                    </td>
                    <td style="border: black 1px solid" width="34%">
                        <b>{{ __('app.pdf.names') }}:</b><br>
                        {{ ucwords(strtolower($permission->name)) }}
                    </td>
                    <td style="border: black 1px solid" width="33%">
                        <b>{{ __('app.pdf.staff_type') }}:</b><br>
                        {{ $permission->staff_type }}
                    </td>
                </tr>
                <tr>
                    <td style="border: black 1px solid" width="33%">
                        <b>{{ __('app.pdf.position') }}:</b><br>
                        {{ $permission->position }}
                    </td>
                    <td style="border: black 1px solid" width="34%">
                        <b>{{ __('app.pdf.assigned_to') }}:</b><br>
                        {{ $permission->assigned_to }}
                    </td>
                    <td style="border: black 1px solid" width="33%">
                        <b>{{ __('app.pdf.permission_type') }}:</b><br>
                        {{ $permission->permission_type }}
                    </td>
                </tr>
                <tr>
                    <td style="border: black 1px solid" width="33%">
                        <b>{{ __('app.pdf.duration') }}:</b><br>
                        {{ $permission->duration }}
                    </td>
                    <td style="border: black 1px solid" width="34%">
                         @php $separarDesde =  explode('-', $permission->since); @endphp
                         @php $fechaDesde=  $separarDesde[2].'/'.$separarDesde[1].'/'.$separarDesde[0]; @endphp
                        <b>{{ __('app.pdf.since') }}:</b><br>
                        {{ $fechaDesde }}
                    </td>
                    <td style="border: black 1px solid" width="33%">
                         @php $separarHasta =  explode('-', $permission->until); @endphp
                         @php $fechaHasta=  $separarHasta[2].'/'.$separarHasta[1].'/'.$separarHasta[0]; @endphp
                        <b>{{ __('app.pdf.until') }}:</b><br>
                        {{ $fechaHasta }}
                    </td>
                </tr>
                <tr>
                    <td style="border: black 1px solid" width="33%">
                        <b>{{ __('app.pdf.requires_substitute') }}</b><br>
                        @if($permission->substitute == 1)
                            {{ __('app.common.yes') }}
                        @elseif($permission->substitute == 0)
                            {{ __('app.common.no') }}
                        @endif
                    </td>
                    <td colspan="2" style="border: black 1px solid" width="67%">
                        <b>{{ __('app.pdf.condition') }}:</b><br>
                        @if($permission->approval == 1)
                            {{ __('app.status.approved') }}
                        @elseif($permission->approval == 0)
                            {{ __('app.status.rejected') }}
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
    </body>
</html>