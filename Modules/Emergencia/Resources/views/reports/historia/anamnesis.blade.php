@php
    $aEmergencia = $atencion->atencionEmergencia;
@endphp

<table class="table table-condensed">
    <tr>
        <td colspan="2" class="text-center">
            <b>ANAMNESIS:</b>
        </td>
    </tr>
    <tr>
        <td>
            <b>MOTIVO DE CONSULTA:</b>
            {{ $aEmergencia->MotivoConsulta}}
        </td>
    </tr>
    <tr>
        <td>
            <b>TIEMPO DE ENFERMEDAD:</b>
            {{ $aEmergencia->TiempoEnfermedad}}
        </td>
    </tr>
    <tr>
        <td>
            <b>RELATO:</b>
            {{ $aEmergencia->Relato}}
        </td>
    </tr>
    <tr>
        <td>
            <b>ANTECEDENTES:</b>
            {{ $aEmergencia->Antecedentes}}
        </td>
    </tr>
    <tr>
        <td colspan="2" class="text-center">
            <b>EXAMEN FISICO:</b>
        </td>
    </tr>
    <tr>
        <td>
            <b>GENERAL:</b>
            {{ $aEmergencia->EFGeneral}}
        </td>
    </tr>
    <tr>
        <td>
            <b>RESPIRATORIO:</b>
            {{ $aEmergencia->EFRespiratorio}}
        </td>
    </tr>
    <tr>
        <td>
            <b>CARDIOVASCULAR:</b>
            {{ $aEmergencia->EFCardiovascular}}
        </td>
    </tr>
    <tr>
        <td>
            <b>ABDOMEN:</b>
            {{ $aEmergencia->EFAbdomen}}
        </td>
    </tr>
    <tr>
        <td>
            <b>NEUROLOGICO:</b>
            {{ $aEmergencia->EFNeurologico}}
        </td>
    </tr>
    <tr>
        <td>
            <b>GENITOURINARIO:</b>
            {{ $aEmergencia->EFGenitorurinario}}
        </td>
    </tr>
    <tr>
        <td>
            <b>LOCOMOTOR:</b>
            {{ $aEmergencia->EFLocomotor}}
        </td>
    </tr>
    <tr>
        <td>
            <b>OTROS:</b>
            {{ $aEmergencia->EFOtros}}
        </td>
    </tr>
</table>