@php

    // 0	Sin Destino
    // 1	Alta
    // 2	Citado
    // 3	Ref. Emergencia
    // 4	Ref. Consulta Externa
    // 5	Ref. Apoyo al Diax
    // 6	Contrarreferido
    // 7	Fallecido
    // 8	Hospitalizado
    // 9	Corte Administrativo

    $destinoAlta = $fua->IdDestinoAsegurado==1 ? 'X' : '';
    $destinoCita = $fua->IdDestinoAsegurado==2 ? 'X' : '';
    $destinoHosp = $fua->IdDestinoAsegurado==8 ? 'X' : '';

    $destinoRefEmergencia = $fua->IdDestinoAsegurado==3 ? 'X' : '';
    $destinoRefCe = $fua->IdDestinoAsegurado==4 ? 'X' : '';
    $destinoRefApoyoDx = $fua->IdDestinoAsegurado==5 ? 'X' : '';

    $destinoContraReferido = $fua->IdDestinoAsegurado==6 ? 'X' : '';
    $destinoFallecido = $fua->IdDestinoAsegurado==7 ? 'X' : '';
    $destinoCorteAdmin = $fua->IdDestinoAsegurado==9 ? 'X' : '';

    $DestinoRefNumero = $fua->DestinoRefNumero;
    $DestinoRefRenaes = $fua->DestinoRefRenaes;
    $DestinoRefEstab = $fua->DestinoRefEstab->Nombre;
@endphp

<table >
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
        <td colspan="19" class="bbrl bold dark bt" style ='font-size: 7pt;'>DESTINO DEL ASEGURADO</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark" rowspan="2"  style ='font-size: 7pt;'>ALTA</td>
        <td colspan="1" class="bbr wx" rowspan="2">{{ $destinoAlta }}</td>
        <td colspan="1" class="bbr bold dark" rowspan="2"  style ='font-size: 7pt;'>CITA</td>
        <td colspan="1" class="bbr wx" rowspan="2">{{ $destinoCita }}</td>
        <td colspan="2" class="bbr bold dark" rowspan="2"  style ='font-size: 7pt;'>HOSPITALIZACION</td>
        <td colspan="1" class="bbr wx" rowspan="2">{{ $destinoHosp }}</td>
        <td colspan="6" class="bbr bold dark">REFERIDO</td>
        <td colspan="1" class="bbr bold dark" rowspan="2" style ='font-size: 7pt;'>CONTRA REFERIDO</td>
        <td colspan="1" class="bbr wx" rowspan="2">{{ $destinoContraReferido }}</td>
        <td colspan="1" class="bbr bold dark" rowspan="2" style ='font-size: 7pt;'>FALLECIDO</td>
        <td colspan="1" class="bbr wx" rowspan="2">{{ $destinoFallecido }}</td>
        <td colspan="1" class="bbr bold dark" rowspan="2" style ='font-size: 7pt;'>CORTE ADMINIS.</td>
        <td colspan="1" class="bbr wx" rowspan="2">{{ $destinoCorteAdmin }}</td>
    </tr>
    <tr>
        <!-- <td colspan="1" class="bbrl">ALTA</td>
        <td colspan="1" class="bbr">X</td>
        <td colspan="1" class="bbr">CITA</td>
        <td colspan="1" class="bbr">X</td>
        <td colspan="2" class="bbr">HOSPITALIZACION</td>
        <td colspan="1" class="bbr">X</td> -->
        <td colspan="1" class="bbr bold dark"  style ='font-size: 7pt;'>EMERGENCIA</td>
        <td colspan="1" class="bbr wx">{{ $destinoRefEmergencia }}</td>
        <td colspan="1" class="bbr bold dark"  style ='font-size: 7pt;'>CONSULTA EXTERNA</td>
        <td colspan="1" class="bbr wx">{{ $destinoRefCe }}</td>
        <td colspan="1" class="bbr bold dark"  style ='font-size: 7pt;'>APOYO AL DIAGNÓSTICO</td>
        <td colspan="1" class="bbr wx">{{ $destinoRefApoyoDx }}</td>
        <!-- <td colspan="1" class="bbr">CONTRA REFERIDO</td>
        <td colspan="1" class="bbr">X</td>
        <td colspan="1" class="bbr">FALLECIDO</td>
        <td colspan="1" class="bbr">X</td>
        <td colspan="1" class="bbr">CORTE ADMINIS.</td>
        <td colspan="1" class="bbr">X</td> -->
    </tr>

    <tr>
        <td colspan="19" class="bbrl bold dark" style ='font-size: 7pt;'>SE REFIERE / CONTRAREFIERE A:</td>
    </tr>
    <tr>
        <td colspan="6" class="bbrl bold dark" style ='font-size: 7pt;'>CÓDIGO RENAES DE LA IPRESS</td>
        <td colspan="9" class="bbr bold dark" style ='font-size: 7pt;'>NOMBRE DE LA IPRESS A LA QUE SE REFIERE / CONTRAREFIERE</td>
        <td colspan="5" class="bbr bold dark" style ='font-size: 7pt;'>HOJA REFER/ CONTRAREF.</td>
    </tr>
    <tr>
        <td colspan="5" class="bbrl">{{ $DestinoRefRenaes }}</td>
        <td colspan="9" class="bbr">{{ $DestinoRefEstab }}</td>
        <td colspan="5" class="bbr">{{ $DestinoRefNumero }}</td>
    </tr>
</table>
