@php
    $datosGenerales = \Modules\Common\Models\Parametro::where('Tipo', 'DATOS_GENERALES')->get();
    $getValue = function($codigo) use($datosGenerales) {
        return $datosGenerales->firstWhere('Codigo', $codigo)->ValorTexto ?? '';
    };

    $nombre =  $getValue('NOMBRE');
    $ruc =  $getValue('RUC_EESS');
    $direccion =  $getValue('DIRECCION');
    $telefono =  $getValue('TELEFONO');

    // dd([
    //     'nombre' => $nombre,
    //     'ruc' => $ruc,
    //     'direccion' => $direccion,
    //     'telefono' => $telefono,
    // ]);
@endphp

<div class="text-center">
    <div class="text-bold">{{ $nombre }}</div>
    <div style="font-size: 12px;">RUC: {{ $ruc }}</div>
    <div style="font-size: 12px;">{{ $direccion }}</div>
    <div style="font-size: 12px;">TEL: {{ $telefono }}</div>
</div>

