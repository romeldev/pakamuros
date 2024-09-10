@php
    use Modules\SISPRO\Models\Maestra\Sexo;

    $TipoDocumento = $fua->TipoDocumento->Descripcion;
    $NroDocumento = $fua->NumeroDocumento;

    $FiliacionDisa = $fua->AfiliacionDisa;
    $FiliacionFormato = $fua->AfiliacionTipoFormato;
    $FiliacionNumero = $fua->AfiliacionNroFormato;

    $APaterno = $fua->ApellidoPaterno;
    $AMaterno = $fua->ApellidoMaterno;
    $PNombre = $fua->PrimerNombre;
    $ONombres = $fua->OtrosNombres;

    $SexoF = $fua->IdSexo==Sexo::FEMENINO? 'X': null;
    $SexoM = $fua->IdSexo==Sexo::MASCULINO? 'X': null;

    $EsGestante = $fua->IdCondicionMaterna==1? 'X': null;
    $EsPuerpera = $fua->IdCondicionMaterna==2? 'X': null;

    $FPartoDia = $fua->FechaParto? $fua->FechaParto->format('d'): null;
    $FPartoMes = $fua->FechaParto? $fua->FechaParto->format('m'): null;
    $FPartoAnio = $fua->FechaParto? $fua->FechaParto->format('Y'): null;

    $FNacDia = $fua->FechaNacimiento->format('d');
    $FNacMes = $fua->FechaNacimiento->format('m');
    $FNacAnio = $fua->FechaNacimiento->format('Y');

    $FFallDia = $fua->FechaFallecimiento? $fua->FechaFallecimiento->format('d') : null;
    $FFallMes = $fua->FechaFallecimiento? $fua->FechaFallecimiento->format('m') : null;
    $FFallAnio = $fua->FechaFallecimiento? $fua->FechaFallecimiento->format('Y') : null;

    $NroHistoria = $fua->NumeroHistoria;
    $Etnia = $fua->Etnia->Descripcion;
@endphp
<table style ='font-size: 7pt;'>

    <tr>
        <td colspan="1" width="3%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="1%"></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width=""></td>
    </tr>

    <tr>
        <td colspan="14" class="bbrl bt bold dark" style ='font-size: 6.5pt;'>DEL ASGURADO / USUARIO</td>
    </tr>
    <tr>
        <td colspan="4" class="bbrl bold dark">IDENTIFICACIÓN</td>
        <td colspan="6" class="bbr bold dark">CÓDIGO DEL ASEGURADO SIS</td>
        <td colspan="4" class="bbr bold dark">ASEGURADO EN OTRAS IAFAS</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark">TDI</td>
        <td colspan="3" class="bbr bold dark">N° DOCUMENTO DE IDENTIDAD</td>
        <td colspan="2" class="bbr bold dark">DIRESA/OTROS</td>
        <td colspan="4" class="bbr bold dark">NÚMERO</td>
        <td colspan="1" class="bbr bold dark">INSTITUCIÓN</td>
        <td colspan="3" class="bbr">{{--*--}}</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl">{{ $TipoDocumento }}</td>
        <td colspan="3" class="bbr">{{ $NroDocumento }}</td>
        <td colspan="2" class="bbr">{{ $FiliacionDisa }}</td>
        <td colspan="2" class="bbr">{{ $FiliacionFormato }}</td>
        <td colspan="2" class="bbr">{{ $FiliacionNumero }}</td>
        <td colspan="1" class="bbr bold dark">COD. SEGURO</td>
        <td colspan="3" class="bbr">{{--*--}}</td>
    </tr>

    <tr>
        <td colspan="10" class="bbrl bold dark">APELLIDO PATERNO</td>
        <td colspan="4" class="bbr bold dark">APELLIDO MATERNO</td>
    </tr>
    <tr>
        <td colspan="10" class="bbrl">{{ $APaterno }}</td>
        <td colspan="4" class="bbr">{{ $AMaterno }}</td>
    </tr>
    <tr>
        <td colspan="10" class="bbrl bold dark">PRIMER NOMBRE</td>
        <td colspan="4" class="bbr bold dark">OTROS NOMBRE</td>
    </tr>
    <tr>
        <td colspan="10" class="bbrl">{{ $PNombre }}</td>
        <td colspan="4" class="bbr">{{ strtoupper($ONombres) }}</td>
    </tr>

    <tr>
        <td colspan="3" class="bbrl bold dark">SEXO</td>
        <td colspan="2" class="bbr bold dark">FECHA</td>
        <td colspan="2" class="bbr bold dark">DIA</td>
        <td colspan="2" class="bbr bold dark">MES</td>
        <td colspan="2" class="bbr bold dark" >AÑO</td>
        <td colspan="1" class="bbr bold dark">N° DE HISTORIA CLÍNICA</td>
        <td colspan="2" class="bbr bold dark">ETNIA</td>
    </tr>
    <tr>
        <td colspan="2" class="bbrl bold dark">MASCULINO</td>
        <td colspan="1" class="bbr">{{ $SexoM }}</td>
        <td colspan="2" class="bbr bold dark" rowspan="2" style ='font-size: 6.5pt; width: 160px;'>FECHA PROBABLE DE PARTO / FECHA DE PARTO</td>
        <td colspan="2" class="bbr" rowspan="2">{{ $FPartoDia }}</td>
        <td colspan="2" class="bbr" rowspan="2">{{ $FPartoMes }}</td>
        <td colspan="2" class="bbr" rowspan="2">{{ $FPartoAnio }}</td>
        <td colspan="1" class="bbr" rowspan="2">{{ $NroHistoria }}</td>
        <td colspan="2" class="bbr" rowspan="2">{{ $Etnia }}</td>
    </tr>
    <tr>
        <td colspan="2" class="bbrl bold dark">FEMENINO</td>
        <td colspan="1" class="bbr">{{ $SexoF }}</td>
    </tr>
    <tr>
        <td colspan="3" class="bbrl bold dark">SALUD MATERNA</td>
        <td colspan="2" class="bbr bold dark" rowspan="2">FECHA DE NACIMIENTO</td>
        <td colspan="2" class="bbr" rowspan="2">{{ $FNacDia }}</td>
        <td colspan="2" class="bbr" rowspan="2">{{ $FNacMes }}</td>
        <td colspan="2" class="bbr" rowspan="2">{{ $FNacAnio }}</td>
        <td colspan="2" class="bbr bold dark" >DNI/CNV/AFILIACION DEL RN1</td>
        <td colspan="1" class="bbr">{{--*--}}</td>
    </tr>
    <tr>
        <td colspan="2" class="bbrl bold dark">GESTANTE</td>
        <td colspan="1" class="bbrl">{{ $EsGestante }}</td>
        <td colspan="2" class="bbr bold dark"   >DNI/CNV/AFILIACION DEL RN2</td>
        <td colspan="1" class="bbr">{{--*--}}</td>
    </tr>
    <!-- DIMENSIONAR -->
    <tr>
        <td colspan="2" class="bbrl bold dark">PUERPERA</td>
        <td colspan="1" class="bbr">{{ $EsPuerpera }}</td>
        <td colspan="2" class="bbr bold dark">FECHA DE FALLECIMIENTO</td>
        <td colspan="2" class="bbr">{{ $FFallDia }}</td>
        <td colspan="2" class="bbr">{{ $FFallMes }}</td>
        <td colspan="2" class="bbr">{{ $FFallAnio }}</td>
        <td colspan="2" class="bbr bold dark" >DNI/CNV/AFILIACION DEL RN1</td>
        <td colspan="1" class="bbr">{{--*--}}</td>
    </tr>
</table>
