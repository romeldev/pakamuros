<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>FUA</title>

    {{-- <link href="{{ asset('css/fua.css') }}" rel="stylesheet"> --}}
    {!! cssInline('css/fua.css') !!}
</head>
<body>

    @php
        // dd($fua->toArray());

        
    @endphp
    <table>
        <tr>
            <td>
                @include('sispro::fua.fua0')
            </td>
        </tr>
        <tr>
            <td>
                @include('sispro::fua.fua1')
            </td>
        </tr>
        <tr>
            <td>
                @include('sispro::fua.fua2')
            </td>
        </tr>
        <tr>
            <td>
                @include('sispro::fua.fua3')
            </td>
        </tr>
        <tr>
            <td>
                @include('sispro::fua.fua4')
            </td>
        </tr>
        <tr>
            <td>
                <table>
                    <tr>
                        <td width="60%" class="p0">
                            @include('sispro::fua.fua5')
                        </td>
                        <td width="40%" class="p0" style="padding-left: 5px !important">
                            @include('sispro::fua.fua6')
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td>
                @include('sispro::fua.fua7')
            </td>
        </tr>
        <tr>
            <td>
                @include('sispro::fua.fua8')
            </td>
        </tr>
        <tr>
            <td>
                @include('sispro::fua.footer')
                <div style="page-break-after:always;"></div>
            </td>
        </tr>

        <tr>
            <td>
                @include('sispro::fua.fua9')
            </td>
        </tr>


        {{-- @if ($fua->IdTipoAtencion === 3) --}}
        @if ($esManual)
            {{-- <tr>
                <td>
                    <img src="{{url('/img/fua-reverso-emer.jpg')}}" alt="" width="940px" height="1200px">
                    @include('sispro::fua.footer')
                </td>
            </tr> --}}

            <tr>
                <td>
                    @include('sispro::fua.fua10_manual')
                </td>
            </tr>
            <tr>
                <td>
                    @include('sispro::fua.fua11_manual')
                </td>
            </tr>
            <tr>
                <td>
                    @include('sispro::fua.fua12_manual')
                </td>
            </tr>

            <tr>
                <td>
                    @include('sispro::fua.fua13')
                </td>
            </tr>
            <tr>
                <td>
                    @include('sispro::fua.fua14')
                </td>
            </tr>
            <tr>
                <td>
                    @include('sispro::fua.footer')
                </td>
            </tr>
        @else
            <tr>
                <td>
                    @include('sispro::fua.fua10')
                </td>
            </tr>
            <tr>
                <td>
                    @include('sispro::fua.fua11')
                </td>
            </tr>
            <tr>
                <td>
                    @include('sispro::fua.fua12')
                </td>
            </tr>
            <tr>
                <td>
                    @include('sispro::fua.fua13')
                </td>
            </tr>
            <tr>
                <td>
                    @include('sispro::fua.fua14')
                </td>
            </tr>
            <tr>
                <td>
                    @include('sispro::fua.footer')
                </td>
            </tr>
        @endif
    </table>
</body>
</html>
