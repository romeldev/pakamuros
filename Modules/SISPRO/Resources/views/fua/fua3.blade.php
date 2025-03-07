@php
    $FAteDia = $fua->FechaAtencion->format('d');
    $FAteMes = $fua->FechaAtencion->format('m');
    $FAteAnio = $fua->FechaAtencion->format('Y');
    $FAteHora = $fua->FechaAtencion->format('H:i');

    $AteUps = $fua->CodigoUps;
    $CodPres = $fua->CodigoPrestacion;

    $CodPresServicio = $fua->Servicio->Descripcion;

    $EsAtencionDirecta = $fua->IdModalidadAtencion==1? 'X': null;

    if($esManual){
        $FAteDia = null;
        $FAteMes = null;
        $FAteAnio = null;
        $FAteHora = null;
        // add
        if(in_array($fua->Atencion->IdTipoServicio,[2,3])){ // emergencia y hospi
            $AteUps = null;
            $EsAtencionDirecta = null;
            $CodPres = null;
            $CodPresServicio = null;
        }
        // fin add
    }

    $serviciosAdicionales = implode(',', $fua->FuaServiciosAdicionales->pluck('Codigo')->toArray());

@endphp
<table>
    <tr>
        <td colspan="111" class="bbrl bt bold dark" style='font-weight: bold !important;'>DE LA ATENCIÓN</td>
    </tr>
    <tr>
        <td colspan="5" class="bbrl bold dark" style='font-weight: bold !important;'>FECHA DE LA ATENCIÓN</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>HORA</td>
        <td colspan="3" class="bbr bold dark" style='font-weight: bold !important;'>UPS</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>CÓD.PRESTA.</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important;'>CÓD PRESTACION(ES) ADICIONAL(ES)</td>
        <td colspan="1" class="bbr bold dark text-vertical" rowspan="5" style='font-weight: bold !important;'>HOSPITALIZACIÓN</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important;'>FECHA</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>DIA</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>MES</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important;'>AÑO</td>
    </tr>

    <tr>
        <td colspan="1" class="bbrl bold dark" style='font-weight: bold !important;'>DIA</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important;'>MES</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important;'>AÑO</td>
        <td colspan="1" class="bbr" rowspan="2" style='font-size: 9pt; padding: 1px;'>{{ $FAteHora }}</td>
        <td colspan="3" class="bbr" rowspan="2" style='font-size: 9pt; padding: 1px;'> {{ $AteUps }}</td>
        <td colspan="1" class="bbr" rowspan="2" style='font-size: 9pt'>
            {{ $CodPres }} <br>
            <span style="font-size: 9pt; display: block; overflow: hidden; white-space: nowrap; text-overflow: ellipsis; max-height: 4em; width: 100px" >
                {{ $CodPresServicio}}
            </span>
        </td>
        <td colspan="2" class="bbr" rowspan="2">{{ $serviciosAdicionales }}</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important;'>DE INGRESO</td>
        <td colspan="1" class="bbr">{{--*--}}</td>
        <td colspan="1" class="bbr">{{--*--}}</td>
        <td colspan="2" class="bbr">{{--*--}}</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl" style='font-size: 9pt; padding: 1px;'>{{ $FAteDia }}</td>
        <td colspan="2" class="bbr" style='font-size: 9pt; padding: 1px;'>{{ $FAteMes }}</td>
        <td colspan="2" class="bbr" style='font-size: 9pt; padding: 1px;'> {{ $FAteAnio }}</td>
        <!-- <td colspan="1" class="bbr">10:00</td>
        <td colspan="3" class="bbr">223500</td>
        <td colspan="1" class="bbr">056</td>
        <td colspan="2" class="bbr">{{--*--}}</td> -->
        <td colspan="2" class="bbr bold dark"  style='font-weight: bold !important;'>DE ALTA</td>
        <td colspan="1" class="bbr">{{--*--}}</td>
        <td colspan="1" class="bbr">{{--*--}}</td>
        <td colspan="2" class="bbr">{{--*--}}</td>
    </tr>
    <tr>
        <td colspan="4" class="bbrl bold dark" rowspan="2" style='font-weight: bold !important;'>REPORTE VINCULADO</td>
        <td colspan="4" class="bbr bold dark" style='font-weight: bold !important;'>CÓD.AUTORIZACIÓN</td>
        <td colspan="4" class="bbr bold dark" style='font-weight: bold !important;'>N° FUA A VINCULAR</td>
        <td colspan="2" class="bbr bold dark" rowspan="2" style='font-weight: bold !important;'>DE CORTE ADMINISTRATIVO</td>
        <td colspan="1" class="bbr" rowspan="2">{{--*--}}</td>
        <td colspan="1" class="bbr" rowspan="2">{{--*--}}</td>
        <td colspan="2" class="bbr" rowspan="2">{{--*--}}</td>
    </tr>

    <tr>
        <!-- <td colspan="4" class="bbrl">REPORTE VINCULADO</td> -->
        <td colspan="4" class="bbr" style='font-size: 9pt; padding: 1px;'>{!! $fua->CodigoAutorizacionFormat?? '&nbsp;' !!}</td>
        <td colspan="4" class="bbr" style='font-size: 9pt; padding: 1px;'>{!! $fua->FuaVinculadoFormat?? '&nbsp;' !!}</td>
        <!-- <td colspan="2" class="bbr">DE CORTE ADMINISTRATIVO</td>
        <td colspan="1" class="bbr">{{--*--}}</td>
        <td colspan="1" class="bbr">{{--*--}}</td>
        <td colspan="1" class="bbr">{{--*--}}</td> -->
    </tr>

    <tr>
        <td colspan="111" class="bbrl bold dark bt" style='font-weight: bold !important;'>CONCEPTO PRESTACIONAL</td>
    </tr>

    <tr>
        <td colspan="2" class="bbrl bold dark" rowspan="3" style='font-weight: bold !important;'>ATENCIÓN DIRECTA</td>
        <td colspan="1" class="bbr" rowspan="3" style='font-size: 9pt; padding: 1px;'>{{ $EsAtencionDirecta }}</td>
        <td colspan="8" class="bbr bold" rowspan="3" style='font-size: 9pt'>
            {{-- COB EXTRAORDINARIA --}}
        </td>
        {{-- <td colspan="1" class="bbr bold dark" rowspan="3" style='font-weight: bold !important;'> TRASLADO</td> --}}
        <td colspan="1" class="bbr" rowspan="3">{{--*--}}</td>
        <td colspan="7" class="bbr bold dark" style='font-weight: bold !important;'>SEPELIO</td>
    </tr>
    <tr>
        <!-- <td colspan="2" class="bbrl">ATENCIÓN DIRECTA</td>
        <td colspan="1" class="bbr">X</td> -->
        {{-- <td colspan="7" class="bbr" >COB EXTRAORDINARIA</td> --}}
        <!-- <td colspan="1" class="bbr">TRASLADO</td>
        <td colspan="1" class="bbr">{{--*--}}</td> -->
        <td colspan="2" class="bbr dark" rowspan="2" style='font-weight: bold !important;'>NATIMUERTO</td>
        <td colspan="1" class="bbr" rowspan="2">{{--*--}}</td>
        <td colspan="1" class="bbr dark" rowspan="2" style='font-weight: bold !important;'>OBITO</td>
        <td colspan="1" class="bbr" rowspan="2">{{--*--}}</td>
        <td colspan="1" class="bbr dark" rowspan="2" style='font-weight: bold !important;'>OTRO</td>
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