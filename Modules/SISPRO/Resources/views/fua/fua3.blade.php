@php
    $FAteDia = $fua->FechaAtencion->format('d');
    $FAteMes = $fua->FechaAtencion->format('m');
    $FAteAnio = $fua->FechaAtencion->format('Y');
    $FAteHora = $fua->FechaAtencion->format('H:i');


    if($esManual){
        $FAteDia = null;
        $FAteMes = null;
        $FAteAnio = null;
        $FAteHora = null;
    }

    $AteUps = $fua->CodigoUps;
    $CodPres = $fua->CodigoPrestacion;

    $CodPresServicio = $fua->Servicio->Descripcion;

    $EsAtencionDirecta = $fua->IdModalidadAtencion==1? 'X': null;
@endphp
<table >
    <tr>
        <td colspan="19" class="bbrl bt bold dark" style ='font-size: 6.5pt;'>DE LA ATENCIÓN</td>
    </tr>
    <tr>
        <td colspan="5" class="bbrl bold dark" style ='font-size: 6.5pt;'>FECHA DE LA ATENCIÓN</td>
        <td colspan="1" class="bbr bold dark" style ='font-size: 6.5pt;'>HORA</td>
        <td colspan="3" class="bbr bold dark" style ='font-size: 6.5pt;'>UPS</td>
        <td colspan="1" class="bbr bold dark" style ='font-size: 6.5pt;'>CÓD.PRESTA.</td>
        <td colspan="2" class="bbr bold dark" style ='font-size: 6.5pt;'>CÓD PRESTACION(ES) ADICIONAL(ES)</td>
        <td colspan="1" class="bbr bold dark text-vertical" rowspan="5" style ='font-size: 6.5pt;'>HOSPITALIZACIÓN</td>
        <td colspan="2" class="bbr bold dark" style ='font-size: 6.5pt;'>FECHA</td>
        <td colspan="1" class="bbr bold dark" style ='font-size: 6.5pt;'>DIA</td>
        <td colspan="1" class="bbr bold dark" style ='font-size: 6.5pt;'>MES</td>
        <td colspan="2" class="bbr bold dark" style ='font-size: 6.5pt;'>AÑO</td>
    </tr>

    <tr>
        <td colspan="1" class="bbrl bold dark" style ='font-size: 6.5pt;'>DIA</td>
        <td colspan="2" class="bbr bold dark" style ='font-size: 6.5pt;'>MES</td>
        <td colspan="2" class="bbr bold dark" style ='font-size: 6.5pt;'>AÑO</td>
        <td colspan="1" class="bbr" rowspan="2">{{ $FAteHora }}</td>
        <td colspan="3" class="bbr" rowspan="2">{{ $AteUps }}</td>
        <td colspan="1" class="bbr" rowspan="2">
            {{ $CodPres }} <br>
            <span style="font-size: 6pt; display: block; overflow: hidden; white-space: nowrap; text-overflow: ellipsis; max-height: 4em; width: 100px">
                {{ $CodPresServicio}}
            </span>
        </td>
        <td colspan="2" class="bbr" rowspan="2">{{--*--}}</td>
        <td colspan="2" class="bbr bold dark" style ='font-size: 6.5pt;'>DE INGRESO</td>
        <td colspan="1" class="bbr">{{--*--}}</td>
        <td colspan="1" class="bbr">{{--*--}}</td>
        <td colspan="2" class="bbr">{{--*--}}</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl">{{ $FAteDia }}</td>
        <td colspan="2" class="bbr">{{ $FAteMes }}</td>
        <td colspan="2" class="bbr">{{ $FAteAnio }}</td>
        <!-- <td colspan="1" class="bbr">10:00</td>
        <td colspan="3" class="bbr">223500</td>
        <td colspan="1" class="bbr">056</td>
        <td colspan="2" class="bbr">{{--*--}}</td> -->
        <td colspan="2" class="bbr bold dark" style ='font-size: 6.5pt;'>DE ALTA</td>
        <td colspan="1" class="bbr">{{--*--}}</td>
        <td colspan="1" class="bbr">{{--*--}}</td>
        <td colspan="2" class="bbr">{{--*--}}</td>
    </tr>
    <tr>
        <td colspan="4" class="bbrl bold dark" rowspan="2" style ='font-size: 6.5pt;'>REPORTE VINCULADO</td>
        <td colspan="4" class="bbr bold dark" style ='font-size: 6.5pt;'>CÓD.AUTORIZACIÓN</td>
        <td colspan="4" class="bbr bold dark" style ='font-size: 6.5pt;'>N° FUA A VINCULAR</td>
        <td colspan="2" class="bbr bold dark" rowspan="2" style ='font-size: 6.5pt;'>DE CORTE ADMINISTRATIVO</td>
        <td colspan="1" class="bbr" rowspan="2">{{--*--}}</td>
        <td colspan="1" class="bbr" rowspan="2">{{--*--}}</td>
        <td colspan="2" class="bbr" rowspan="2">{{--*--}}</td>
    </tr>

    <tr>
        <!-- <td colspan="4" class="bbrl">REPORTE VINCULADO</td> -->
        <td colspan="4" class="bbr">{!! $fua->CodigoAutorizacionFormat?? '&nbsp;' !!}</td>
        <td colspan="4" class="bbr">{!! $fua->FuaVinculadoFormat?? '&nbsp;' !!}</td>
        <!-- <td colspan="2" class="bbr">DE CORTE ADMINISTRATIVO</td>
        <td colspan="1" class="bbr">{{--*--}}</td>
        <td colspan="1" class="bbr">{{--*--}}</td>
        <td colspan="1" class="bbr">{{--*--}}</td> -->
    </tr>

    <tr>
        <td colspan="19" class="bbrl bold dark bt" style ='font-size: 6.5pt;'>CONCEPTO PRESTACIONAL</td>
    </tr>

    <tr>
        <td colspan="2" class="bbrl bold dark" rowspan="3" style ='font-size: 6.5pt; width: 700px'>ATENCIÓN DIRECTA</td>
        <td colspan="1" class="bbr" rowspan="3">{{ $EsAtencionDirecta }}</td>
        <td colspan="8" class="bbr bold" rowspan="3">
            {{-- COB EXTRAORDINARIA --}}
        </td>
        {{-- <td colspan="1" class="bbr bold dark" rowspan="3">TRASLADO</td> --}}
        <td colspan="1" class="bbr" rowspan="3">{{--*--}}</td>
        <td colspan="7" class="bbr bold dark" style ='font-size: 6.5pt;'>SEPELIO</td>
    </tr>
    <tr>
        <!-- <td colspan="2" class="bbrl">ATENCIÓN DIRECTA</td>
        <td colspan="1" class="bbr">X</td> -->
        {{-- <td colspan="7" class="bbr">COB EXTRAORDINARIA</td> --}}
        <!-- <td colspan="1" class="bbr">TRASLADO</td>
        <td colspan="1" class="bbr">{{--*--}}</td> -->
        <td colspan="2" class="bbr dark" rowspan="2" style ='font-size: 6.5pt;'>NATIMUERTO</td>
        <td colspan="1" class="bbr" rowspan="2">{{--*--}}</td>
        <td colspan="1" class="bbr dark" rowspan="2" style ='font-size: 6.5pt;'>OBITO</td>
        <td colspan="1" class="bbr" rowspan="2">{{--*--}}</td>
        <td colspan="1" class="bbr dark" rowspan="2" style ='font-size: 6.5pt;'>OTRO</td>
        <td colspan="1" class="bbr" rowspan="2">{{--*--}}</td>
    </tr>
    <tr>
        <!-- <td colspan="2" class="bbrl">ATENCIÓN DIRECTA</td>
        <td colspan="1" class="bbr">X</td> -->
        {{-- <td colspan="7" class="bbr">COB EXTRAORDINARIA</td> --}}
        <!-- <td colspan="1" class="bbr">TRASLADO</td>
        <td colspan="1" class="bbr">{{--*--}}</td> -->
        <!-- <td colspan="2" class="bbr">NATIMUERTO</td>
        <td colspan="1" class="bbr">X</td>
        <td colspan="1" class="bbr">OBITO</td>
        <td colspan="1" class="bbr">X</td>
        <td colspan="1" class="bbr">OTRO</td>
        <td colspan="1" class="bbr">X</td> -->
    </tr>
</table>
