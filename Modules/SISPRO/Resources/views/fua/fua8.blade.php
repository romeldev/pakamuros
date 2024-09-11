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
        <td colspan="1" class="bbrl bold dark bt">N° DE DNI</td>
        <td colspan="5" class="bbr bold dark bt">NOMBRE DEL RESPONSABLE DE LA ATENCION</td>
        <td colspan="2" class="bbr bold dark bt" width="100">N° DE COLEGIATURA</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl">{{ $ResponsableDni }}</td>
        <td colspan="5" class="bbr">{!! $ResponsableNombre !!}</td>
        <td colspan="2" class="bbr">{{ $ResponsableColegiatura }}</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark">RESPONSABLE DE LA ATENCIÓN</td>
        <td colspan="1" class="bbr">{{ $ResponsableTipoPersonal }}</td>
        <td colspan="1" class="bbr bold dark">ESPECIALIDAD</td>
        <td colspan="1" class="bbr" style="width: 200px !important; font-size: 6px">
            {{ $ResponsableEspecialidad }}
        </td>
        <td colspan="1" class="bbr bold dark">N° RNE</td>
        <td colspan="1" class="bbr">{{ $ResponsableRne }}</td>
        <td colspan="1" class="bbr bold dark">EGRESADO</td>
        <td colspan="1" class="bbr wx">{{ $ResponsableEgresado }}</td>
    </tr>
    <tr>
        <td colspan="12" class="bl br bb bt" style='font-size: 5.5pt'>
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