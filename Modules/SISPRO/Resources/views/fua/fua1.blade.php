
@php
    use Modules\SISPRO\Models\Maestra\OrigenPersonal;
    use Modules\SISPRO\Models\Maestra\LugarAtencion;
    use Modules\SISPRO\Models\Maestra\TipoAtencion;
    use App\SIGH\Models\Maestra\TipoServicio;


    $CodigoIpress = $fua->IpressRenaes;
    $NombreIpress = $fua->Ipress->Nombre;
    $prestacion=$fua->CodigoPrestacion;

    $atencion = $fua->Atencion;


    $DeLaIpress = $fua->PersonalAtiende==OrigenPersonal::DEL_ESTABLECIMIENTO || $fua->PersonalAtiende==OrigenPersonal::TELESALUD? 'X' : null;
    $Itinerante = $fua->PersonalAtiende==OrigenPersonal::ITINERANTE? 'X' : null;
    $OfertaFlexible = $fua->PersonalAtiende==OrigenPersonal::ORFERTA_FLEXIBLE? 'X' : null;
    $CodigoOfertaFlexible = $fua->CodigoOfertaFlexible?? null;

    $LugarAtencionIntramural = $fua->IdLugarAtencion==LugarAtencion::INTRAMURAL? 'X' : null;
    $LugarAtencionExtramural = $fua->IdLugarAtencion==LugarAtencion::EXTRAMURAL? 'X' : null;

    //if($prestacion<>300){
    if($atencion->IdTipoServicio <> TipoServicio::TELESALUD ){
        $AtencionAmbulatoria = $fua->IdTipoAtencion==TipoAtencion::AMBULATORIA? 'X' : null;
        $AtencionReferencia = $fua->IdTipoAtencion==TipoAtencion::REFERENCIA? 'X' : null;
        $AtencionEmergencia = $fua->IdTipoAtencion==TipoAtencion::EMERGENCIA? 'X' : null;
    }  else {
        $AtencionAmbulatoria =  null;
        $AtencionReferencia =  null;
        $AtencionEmergencia = null;
    }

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
<table   >
    <tr>
        <td colspan="10" class="ba bold dark" style='font-weight: bold !important;'>DE LA INSTITUCION PRESTADORA DE SERVICIOS DE SALUD</td>
    </tr>

    <tr>
        <td colspan="3" class="bbrl bold dark" style='font-weight: bold !important;'>CÓDIGO RENAES DE LA IPRESS</td>
        <td colspan="7" class="bbr bold dark" style='font-weight: bold !important;' >NOMBRE DE LA IPRESS QUE REALIZA LA ATENCIÓN</td>
    </tr>
    <tr>

        <td colspan="3" class="bbrl" style='font-size: 11pt; padding: 1px;'>{{ $CodigoIpress }}</td>
        <td colspan="7" class="bbr" style='font-size: 11pt; padding: 1px;'>{{ $NombreIpress }}</td>
    </tr>

    <tr>
        <td colspan="3" class="bbrl bold dark" style='font-weight: bold !important;'>PERSONAL QUE ATIENDE</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important;'>LUGAR DE ATENCIÓN</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important;'>ATENCIÓN</td>
        <td colspan="3" class="bbr bold dark" style='font-weight: bold !important;'>REFERENCIA REALIZADA POR</td>
    </tr>

    <tr>
        <td colspan="1" class="bbrl bold dark" style='font-weight: bold !important;'>DE LA IPRESS</td>
        <td colspan="1" class="bbr" width="20px" style='font-size: 11pt; padding: 1px;'>{{ $DeLaIpress }}</td>
        <td colspan="1" class="bbr bold dark"  style='font-weight: bold !important;'>CODIGO DE LA OFERTA FLEXIBLE</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>INTRAMURAL</td>
        <td colspan="1" class="bbr" width="20px" style='font-size: 11pt; padding: 1px;'>{{ $LugarAtencionIntramural }}</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>AMBULATORIA</td>
        <td colspan="1" class="bbr" width="20px" style='font-size: 11pt; padding: 1px;'>{{ $AtencionAmbulatoria }}</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>CÓD.RENAES</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>NOMBRE DE LA IPRESS U OFERTA FLEXIBLE</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>N° HOJA DE REFERENCIA</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark" style='font-weight: bold !important;'>ITINERANTE</td>
        <td colspan="1" class="bbr" width="20px" style='font-size: 11pt; padding: 1px;'>{{ $Itinerante }}</td>
        <td colspan="1" class="bbr" rowspan="2" style='font-size: 11pt; padding: 1px;'>{{ $CodigoOfertaFlexible }}</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>EXTRAMURAL</td>
        <td colspan="1" class="bbr" width="20px" style='font-size: 11pt; padding: 1px;'>{{ $LugarAtencionExtramural }}</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>REFERENCIA</td>
        <td colspan="1" class="bbr" width="20px" style='font-size: 11pt; padding: 1px;'>{{ $AtencionReferencia }}</td>
        <td colspan="1" class="bbr" rowspan="2" style='font-size: 11pt; padding: 1px;'>{{ $ReferenciaOrigenCodigo }}</td>
        <td colspan="1" class="bbr" rowspan="2" style='font-size: 11pt; padding: 1px;'>{{ $ReferenciaOrigenNombre }}</td>
        <td colspan="1" class="bbr" rowspan="2" style='font-size: 11pt; padding: 1px;'>{{ $ReferenciaOrigenNumero }}</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark" style = 'width: 100px; font-weight: bold !important'>OFERTA FLEXIBLE</td>
        <td colspan="1" class="bbr" width="20px" style='font-size: 11pt; padding: 1px;'>{{ $OfertaFlexible }}</td>
        <!-- <td colspan="1" class="bbr"></td> -->
        <td colspan="2" class="bbr"></td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>EMERGENCIA</td>
        <td colspan="1" class="bbr" width="20px" style='font-size: 11pt; padding: 1px;'>{{ $AtencionEmergencia }}</td>
        <!-- <td colspan="1" class="bbr"></td>
        <td colspan="1" class="bbr"></td>
        <td colspan="1" class="bbr"></td> -->
    </tr>
</table>
