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
    //dd($logoHospital)
@endphp

<div class="text-center">
    <img src="{{ asset('img/hosp-logo.jpg') }}" alt="Logo" style="width: 100px; height: 100px;padding-bottom:0px; margin-bottom:0px">
    <div class="text-bold">{{ $nombre }}</div>
    <div style="font-size: 12px;">RUC: {{ $ruc }}</div>
    <div style="font-size: 12px;">{{ $direccion }}</div>
    <div style="font-size: 12px;">TEL: {{ $telefono }}</div>
</div>

