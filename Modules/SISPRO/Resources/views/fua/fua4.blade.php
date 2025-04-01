@php
    use App\SIGH\Models\Maestra\TipoServicio;

    // 0	Sin Destino
    // 1	Alta
    // 2	Citado
    // 3	Ref. Emergencia
    // 4	Ref. Consulta Externa
    // 5	Ref. Apoyo al Diax
    // 6	Contrarreferido
    // 7	Fallecido
    // 8	Hospitalizado
    // 11	Corte Administrativo

    $prestacion=$fua->CodigoPrestacion;

    $atencion = $fua->Atencion;

    //if($prestacion<>300){
    if($atencion->IdTipoServicio <> TipoServicio::TELESALUD ){
        $destinoAlta = $fua->IdDestinoAsegurado==1 ? 'X' : '';
        $destinoCita = $fua->IdDestinoAsegurado==2 ? 'X' : '';
        $destinoHosp = $fua->IdDestinoAsegurado==8 ? 'X' : '';

        $destinoRefEmergencia = $fua->IdDestinoAsegurado==3 ? 'X' : '';
        $destinoRefCe = $fua->IdDestinoAsegurado==4 ? 'X' : '';
        $destinoRefApoyoDx = $fua->IdDestinoAsegurado==5 ? 'X' : '';

        $destinoContraReferido = $fua->IdDestinoAsegurado==6 ? 'X' : '';
        $destinoFallecido = $fua->IdDestinoAsegurado==7 ? 'X' : '';
        $destinoCorteAdmin = $fua->IdDestinoAsegurado==11 ? 'X' : '';
    }else{
        $destinoAlta = '';
        $destinoCita = '';
        $destinoHosp = '';

        $destinoRefEmergencia = '';
        $destinoRefCe = '';
        $destinoRefApoyoDx = '';

        $destinoContraReferido = '';
        $destinoFallecido = '';
        $destinoCorteAdmin = '';
    }
    


    $DestinoRefNumero = $fua->DestinoRefNumero;
    $DestinoRefRenaes = $fua->DestinoRefRenaes;
    $DestinoRefEstab = $fua->DestinoRefEstab->Nombre;
@endphp

<table>
    <tr>
        <td colspan="1" width=""></td>
        <td colspan="1" width="20px"></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width="20px"></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width="20px"></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width="20px"></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width="20px"></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width="20px"></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width="20px"></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width="20px"></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width="20px"></td>
    </tr>
    <tr>
        <td colspan="111" class="bbrl bold dark bt" style='font-weight: bold !important;'>DESTINO DEL ASEGURADO</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark" rowspan="2" style='font-weight: bold !important;'>ALTA</td>
        <td colspan="1" class="bbr wx" rowspan="2" style='font-size: 11pt; padding: 1px;'>{{ $destinoAlta }}</td>
        <td colspan="1" class="bbr bold dark" rowspan="2" style='font-weight: bold !important;'>CITA</td>
        <td colspan="1" class="bbr wx" rowspan="2" style='font-size: 11pt; padding: 1px;'>{{ $destinoCita }}</td>
        <td colspan="2" class="bbr bold dark" rowspan="2" style='font-weight: bold !important;'> HOSPITALIZACION</td>
        <td colspan="1" class="bbr wx" rowspan="2" style='font-size: 11pt; padding: 1px;'>{{ $destinoHosp }}</td>
        <td colspan="6" class="bbr bold dark" style='font-weight: bold !important;'>REFERIDO</td>
        <td colspan="1" class="bbr bold dark" rowspan="2" style='font-weight: bold !important;'>CONTRA REFERIDO</td>
        <td colspan="1" class="bbr wx" rowspan="2" style='font-size: 11pt; padding: 1px;'>{{ $destinoContraReferido }}</td>
        <td colspan="1" class="bbr bold dark" rowspan="2" style='font-weight: bold !important;'>FALLECIDO</td>
        <td colspan="1" class="bbr wx" rowspan="2" style='font-size: 11pt; padding: 1px;'>{{ $destinoFallecido }}</td>
        <td colspan="1" class="bbr bold dark" rowspan="2" style='font-weight: bold !important;'>CORTE ADMINIS.</td>
        <td colspan="1" class="bbr wx" rowspan="2" style='font-size: 11pt; padding: 1px;'>{{ $destinoCorteAdmin }}</td>
    </tr>
    <tr>
        <!-- <td colspan="1" class="bbrl">ALTA</td>
        <td colspan="1" class="bbr">X</td>
        <td colspan="1" class="bbr">CITA</td>
        <td colspan="1" class="bbr">X</td>
        <td colspan="2" class="bbr">HOSPITALIZACION</td>
        <td colspan="1" class="bbr">X</td> -->
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>EMERGENCIA</td>
        <td colspan="1" class="bbr wx" style='font-size: 11pt; padding: 1px;'>{{ $destinoRefEmergencia }}</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>CONSULTA EXTERNA</td>
        <td colspan="1" class="bbr wx" style='font-size: 11pt; padding: 1px;'>{{ $destinoRefCe }}</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>APOYO AL DIAGNÓSTICO</td>
        <td colspan="1" class="bbr wx" style='font-size: 11pt; padding: 1px;'>{{ $destinoRefApoyoDx }}</td>
        <!-- <td colspan="1" class="bbr">CONTRA REFERIDO</td>
        <td colspan="1" class="bbr">X</td>
        <td colspan="1" class="bbr">FALLECIDO</td>
        <td colspan="1" class="bbr">X</td>
        <td colspan="1" class="bbr">CORTE ADMINIS.</td>
        <td colspan="1" class="bbr">X</td> -->
    </tr>

    <tr>
        <td colspan="111" class="bbrl bold dark" style='font-weight: bold !important;'>SE REFIERE / CONTRAREFIERE A:</td>
    </tr>
    <tr>
        <td colspan="5" class="bbrl bold dark" style='font-weight: bold !important;'>CÓDIGO RENAES DE LA IPRESS</td>
        <td colspan="11" class="bbr bold dark" style='font-weight: bold !important;'>NOMBRE DE LA IPRESS A LA QUE SE REFIERE / CONTRAREFIERE</td>
        <td colspan="5" class="bbr bold dark" style='font-weight: bold !important;'>HOJA REFER/ CONTRAREF.</td>
    </tr>

    @if ($esManual)
        <tr>
            <td colspan="5" class="bbrl" style='font-size: 11pt; padding: 1px;'>&nbsp;</td>
            <td colspan="11" class="bbr" style='font-size: 11pt; padding: 1px;'>&nbsp;</td>
            <td colspan="5" class="bbr" style='font-size: 11pt; padding: 1px;'>&nbsp;</td>
        </tr>
    @else
        <tr>
            <td colspan="5" class="bbrl" style='font-size: 11pt; padding: 1px;'>{{ $DestinoRefRenaes }}</td>
            <td colspan="11" class="bbr" style='font-size: 11pt; padding: 1px;'>{{ $DestinoRefEstab }}</td>
            <td colspan="5" class="bbr" style='font-size: 11pt; padding: 1px;'>{{ $DestinoRefNumero }}</td>
        </tr>
    @endif
</table>