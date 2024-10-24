<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="stylesheet" href="{{ asset('css/oficio.css') }}">
    {{-- {!! cssInLine('css/oficio.css') !!} --}}
</head>

<body>
    <table width="100%">
        <tr>
            <td width="10%" class="text-center">
                {{-- <img src="{{ url('img/logo-minsa.png') }}" alt="" width="150px"> --}}
                <img src="{{imgInLine('img/logo-minsa.png')}}" alt="" width="150px">
            </td>
            <td class="text-center">
                <span>FORMATO ICI PECOSEO</span> <br>
                <strong>FILTROS:
                    Almacen: {{ $meta['almacen'] }}
                    F.Movimiento: ({{ $meta['fechaIni'] }} al {{ $meta['fechaFin'] }})
                </strong> <br>
                @if (isset($meta['insumo']))
                    <strong>INSUMO: {{ $meta['insumo'] }}</strong>
                @endif
                {{-- <span>EXISTEN: </span> <br> --}}
            </td>
            <td width="10%" class="text-center">
                {{-- <img src="{{ url('img/logo-sismed.png') }}" alt="" width="150px"> --}}
                <img src="{{imgInLine('img/logo-sismed.png')}}" alt="" width="150px">
            </td>
        </tr>
    </table>
</body>

</html>
