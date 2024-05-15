@php($datosGenerales = \Modules\Common\Models\Parametro::where('Tipo', 'DATOS_GENERALES')->get()) 
@php($getValue = function($codigo) use($datosGenerales) {
    return $datosGenerales->firstWhere('Codigo', $codigo)->ValorTexto ?? '';
})
@php($nombre =  $getValue('NOMBRE'))
@php($ruc =  $getValue('RUC_EESS'))
@php($direccion =  $getValue('DIRECCION'))
@php($telefono =  $getValue('TELEFONO'))
@php($logoHospital = logoHospital('base64'))

<table width="100%">
    <tr>
        <td class="text-center">
            @if ($logoHospital)
                <img src="{{ $logoHospital }}" alt='Logo' width="70"><br>
            @endif
            <strong class="font-size-12">{{ $nombre }}</strong> <br>
            <span class="font-size-9">RUC: {{ $ruc }}</span> <br>
            <span class="font-size-8">{{ $direccion  }}</span> <br>
            <span class="font-size-9">CENTRAL TEL: {{ $telefono  }}</span> <br>            
        </td>
    </tr>
</table>
