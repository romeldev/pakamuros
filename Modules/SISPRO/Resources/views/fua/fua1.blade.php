
@php
    use Modules\SISPRO\Models\Maestra\OrigenPersonal;
    use Modules\SISPRO\Models\Maestra\LugarAtencion;
    use Modules\SISPRO\Models\Maestra\TipoAtencion;


    $CodigoIpress = $fua->IpressRenaes;
    $NombreIpress = $fua->Ipress->Nombre;

    $DeLaIpress = $fua->PersonalAtiende==OrigenPersonal::DEL_ESTABLECIMIENTO? 'X' : null;
    $Itinerante = $fua->PersonalAtiende==OrigenPersonal::ITINERANTE? 'X' : null;
    $OfertaFlexible = $fua->PersonalAtiende==OrigenPersonal::ORFERTA_FLEXIBLE? 'X' : null;
    $CodigoOfertaFlexible = $fua->CodigoOfertaFlexible?? null;

    $LugarAtencionIntramural = $fua->IdLugarAtencion==LugarAtencion::INTRAMURAL? 'X' : null;
    $LugarAtencionExtramural = $fua->IdLugarAtencion==LugarAtencion::EXTRAMURAL? 'X' : null;

    $AtencionAmbulatoria = $fua->IdTipoAtencion==TipoAtencion::AMBULATORIA? 'X' : null;
    $AtencionReferencia = $fua->IdTipoAtencion==TipoAtencion::REFERENCIA? 'X' : null;
    $AtencionEmergencia = $fua->IdTipoAtencion==TipoAtencion::EMERGENCIA? 'X' : null;

    if($fua->IdTipoAtencion==TipoAtencion::REFERENCIA) {
        $ReferenciaOrigenCodigo = $fua->OrigenRefRenaes;
        $ReferenciaOrigenNombre = $fua->establecimientoOrigen->Nombre;
        $ReferenciaOrigenNumero = $fua->OrigenRefNumero;
    }else {
        $ReferenciaOrigenCodigo = null;
        $ReferenciaOrigenNombre = null;
        $ReferenciaOrigenNumero = null;
    }
@endphp
<table >
    <tr>
        <td colspan="10" class="ba bold dark" style ='font-size: 6.5pt;'>DE LA INSTITUCION PRESTADORA DE SERVICIOS DE SALUD</td>
    </tr>

    <tr>
        <td colspan="3" class="bbrl bold dark" style ='font-size: 6.5pt;'>CÓDIGO RENAES DE LA IPRESS</td>
        <td colspan="7" class="bbr bold dark" style ='font-size: 6.5pt;'>NOMBRE DE LA IPRESS QUE REALIZA LA ATENCIÓN</td>
    </tr>
    <tr>
        <td colspan="3" class="bbrl">{{ $CodigoIpress }}</td>
        <td colspan="7" class="bbr">{{ $NombreIpress }}</td>
    </tr>

    <tr>
        <td colspan="3" class="bbrl bold dark">PERSONAL QUE ATIENDE</td>
        <td colspan="2" class="bbr bold dark">LUGAR DE ATENCIÓN</td>
        <td colspan="2" class="bbr bold dark">ATENCIÓN</td>
        <td colspan="3" class="bbr bold dark">REFERENCIA REALIZADA POR</td>
    </tr>

    <tr>
        <td colspan="1" class="bbrl bold dark">DE LA IPRESS</td>
        <td colspan="1" class="bbr" width="20px">{{ $DeLaIpress }}</td>
        <td colspan="1" class="bbr bold dark">CODIGO DE LA OFERTA FLEXIBLE</td>
        <td colspan="1" class="bbr bold dark">INTRAMURAL</td>
        <td colspan="1" class="bbr" width="20px">{{ $LugarAtencionIntramural }}</td>
        <td colspan="1" class="bbr bold dark">AMBULATORIA</td>
        <td colspan="1" class="bbr" width="20px">{{ $AtencionAmbulatoria }}</td>
        <td colspan="1" class="bbr bold dark">CÓD.RENAES</td>
        <td colspan="1" class="bbr bold dark">NOMBRE DE LA IPRESS U OFERTA FLEXIBLE</td>
        <td colspan="1" class="bbr bold dark">N° HOJA DE REFERENCIA</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark">ITINERANTE</td>
        <td colspan="1" class="bbr" width="20px">{{ $Itinerante }}</td>
        <td colspan="1" class="bbr" rowspan="2">{{ $CodigoOfertaFlexible }}</td>
        <td colspan="1" class="bbr bold dark">EXTRAMURAL</td>
        <td colspan="1" class="bbr" width="20px">{{ $LugarAtencionExtramural }}</td>
        <td colspan="1" class="bbr bold dark">REFERENCIA</td>
        <td colspan="1" class="bbr" width="20px">{{ $AtencionReferencia }}</td>
        <td colspan="1" class="bbr" rowspan="2">{{ $ReferenciaOrigenCodigo }}</td>
        <td colspan="1" class="bbr" rowspan="2">{{ $ReferenciaOrigenNombre }}</td>
        <td colspan="1" class="bbr" rowspan="2">{{ $ReferenciaOrigenNumero }}</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark" style = 'width: 100px'>OFERTA FLEXIBLE</td>
        <td colspan="1" class="bbr" width="20px">{{ $OfertaFlexible }}</td>
        <!-- <td colspan="1" class="bbr"></td> -->
        <td colspan="2" class="bbr"></td>
        <td colspan="1" class="bbr bold dark">EMERGENCIA</td>
        <td colspan="1" class="bbr" width="20px">{{ $AtencionEmergencia }}</td>
        <!-- <td colspan="1" class="bbr"></td>
        <td colspan="1" class="bbr"></td>
        <td colspan="1" class="bbr"></td> -->
    </tr>
</table>