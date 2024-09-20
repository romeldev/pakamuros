@php
    $responsable = $fua->FuaResponsable;
    $ResponsableDni = $responsable->NumeroDocumento;
    $ResponsableNombre = $responsable->Empleado->ApellidosNombres;
    $ResponsableColegiatura = $responsable->Colegiatura;
    $ResponsableTipoPersonal = $responsable->IdTipoPersonal;
    $ResponsableRne = $responsable->Rne;

    $ResponsableEgresado = $responsable->EsEgresado===0? 'X': null;
    
    $ResponsableEspecialidad = $responsable->Especialidad->Descripcion;


    if($esManual) {
        // espacio en blanco para html
        $ResponsableDni = null;
        $ResponsableNombre = "&nbsp;";
        $ResponsableColegiatura = null;
        $ResponsableTipoPersonal = null;
        $ResponsableEspecialidad = null;
        $ResponsableRne = null;
        $ResponsableEgresado = null;
    }
@endphp

<table>
    {{-- fila para dimiencionar --}}
    <tr>
        <td colspan="1" width=""></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width="5%"></td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark bt" style=' font-weight: bold !important; '>N° DE DNI</td>
        <td colspan="5" class="bbr bold dark bt" style=' font-weight: bold !important; '>NOMBRE DEL RESPONSABLE DE LA ATENCION</td>
        <td colspan="2" class="bbr bold dark bt" style=' font-weight: bold !important;' width="100">N° DE COLEGIATURA</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl" style='font-size: 9pt'>{{ $ResponsableDni }}</td>
        <td colspan="5" class="bbr" style='font-size: 9pt'>{!! $ResponsableNombre !!}</td>
        <td colspan="2" class="bbr" style='font-size: 9pt'>{{ $ResponsableColegiatura }}</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark" style='font-weight: bold !important;'>RESPONSABLE DE LA ATENCIÓN</td>
        <td colspan="1" class="bbr" style='font-size: 9pt'>{{ $ResponsableTipoPersonal }}</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>ESPECIALIDAD</td>
        <td colspan="1" class="bbr" style="width: 200px !important; font-size: 9px" >
            {{ $ResponsableEspecialidad }}
        </td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>N° RNE</td>
        <td colspan="1" class="bbr" style='font-size: 9pt'>{{ $ResponsableRne }}</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>EGRESADO</td>
        <td colspan="1" class="bbr wx" style='font-size: 9pt'>{{ $ResponsableEgresado }}</td>
    </tr>
    <tr>
        <td colspan="12" class="bl br bb bt">
            1. MÉDICO
            2. FARMACEUTICO
            3. CIRUJANO DENTISTA
            4. BIÓLOGO
            5. OBSTETRIZ
            6. ENFERMERÍA
            7. TRABAJADORA SOCIAL
            8. PSICOLOGA
            9. TECNOLOGO MÉDICO
            10. NUTRICIÓN
            11. TÉCNICO ENFERMERÍA
            12. AUXILIAR DE ENFERMERÍA
            13. OTRO
        </td>
    </tr>
</table>