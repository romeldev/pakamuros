@php
    $datosGenerales = \Modules\Common\Models\Parametro::where('Tipo', 'DATOS_GENERALES')->get();
    $getValue = function($codigo) use($datosGenerales) {
        return $datosGenerales->firstWhere('Codigo', $codigo)->ValorTexto ?? '';
    };

    $nombre =  $getValue('NOMBRE');
    $ruc =  $getValue('RUC_EESS');
    $direccion =  $getValue('DIRECCION');
    $telefono =  $getValue('TELEFONO');

    $logoHospital = logoHospital('base64');
    // dd([
    //     'nombre' => $nombre,
    //     'ruc' => $ruc,
    //     'direccion' => $direccion,
    //     'telefono' => $telefono,
    // ]);
@endphp

<div class="text-center">

    @if ($logoHospital)
    {{-- <img src="{{imgInLine('')}}"> --}}
    {{-- {!! cssInLine('css/oficio.css') !!} --}}

        <img src="{{ $logoHospital }}" alt="Logo" style="width: 100px; height: 100px;">
    @endif

    <div class="text-bold">{{ $nombre }}</div>
    <div style="font-size: 12px;">RUC: {{ $ruc }}</div>
    <div style="font-size: 12px;">{{ $direccion }}</div>
    <div style="font-size: 12px;">TEL: {{ $telefono }}</div>
</div>

