<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Informe Alta</title>

    {{-- importar hce.css --}}
    <link rel="stylesheet" href="{{ asset('css/oficio.css') }}">
    {{-- {!! cssInLine('css/oficio.css') !!} --}}

    <style>
        body {
            font-size: 16px;
            font-family: Tahoma;
        }
    </style>
</head>
<body>
    @php
        $paciente = $atencion->paciente;
        $filiacion = $atencion->DatosAdicionales->SisFiliacion;

        $diagnosticosIngreso = $atencion->AtencionDiagnosticosIngreso;
        $diagnosticosEgreso = $atencion->AtencionDiagnosticosEgreso;

    @endphp

    {{-- TITULO --}}
    <div class="text-center">
        <h3>INFORME DE ALTA</h3>
    </div>

    {{-- NOMBRES Y APELLIDOS --}}
    <p>
        <b>1.- </b>
        <span>
            <b>Nombres y apellidos del paciente: </b>{{ $paciente->ApellidosNombres }}
        </span>
    </p>
    {{-- HISTORIA | EDAD | SEXO | SERVICIO --}}
    <div class="paragraph">
        <b>2.- </b>
        <span style="margin-right: 20px">
            <b>N° HC: </b>{{ $paciente->NumeroHistoria }}
        </span>
        <span style="margin-right: 20px">
            <b>Edad: </b>{{ $paciente->FechaNacimiento? $paciente->FechaNacimiento->age . ' años': '' }}
        </span>
        <span style="margin-right: 20px">
            <b>Sexo: </b>{{ $paciente->Sexo->Descripcion }}
        </span>
        <span>
            <b>Servicio: </b>{{ $atencion->ServicioEgreso->Nombre }}
        </span>
    </div>

    {{-- FECHA INGRESO | FECHA ALTA --}}
    <div class="paragraph">
        <b>3.- </b>
        <span style="margin-right: 20px">
            <b>Fecha de ingreso: </b>{{ $atencion->FechaHoraIngreso->format('d/m/Y H:i') }}
        </span>
        <span style="margin-right: 20px">
            <b>Fecha de alta: </b>{{ $atencion->FechaHoraEgreso? $atencion->FechaHoraEgreso->format('d/m/Y H:i'): null }}
        </span>
    </div>

    <!-- DIAGNÓSTICOS DE INGRESO -->
    <div class="paragraph">
        <b>4.- Diagnósticos de ingreso:</b>
        <ul class="list" style="margin-top: 6px">
            @foreach ($diagnosticosIngreso as $item)
            <li>{{ "{$item->Diagnostico->Codigo} - {$item->Diagnostico->Descripcion} ({$item->SubClasificacionDx->Descripcion})" }}</li>
            @endforeach
        </ul>
    </div>

    <!-- PROCEDIMIENTOS EFECTUADOS -->
    <div class="paragraph">
        <b>5.- Procedimientos efectuados:</b>
        <div class="text-justify">
            {!! nl2br(e($atencion->AtencionAlta->Procedimientos)) !!}
        </div>
    </div>

    <!-- TRATAMIENTOS -->
    <div class="paragraph">
        <b>6.- Tratamientos:</b>
        <div class="text-justify">
            {!! nl2br(e($atencion->AtencionAlta->Tratamientos)) !!}
        </div>
    </div>

    <!-- DIAGNÓSTICOS DE INGRESO -->
    <div class="paragraph">
        <b>7.- Diagnósticos de alta:</b>
        <ul class="list" style="margin-top: 6px">
            @foreach ($diagnosticosEgreso as $item)
            <li>{{ "{$item->Diagnostico->Codigo} - {$item->Diagnostico->Descripcion} ({$item->SubClasificacionDx->Descripcion})" }}</li>
            @endforeach
        </ul>
    </div>

    <!-- PRONÓSTICO -->
    <div class="paragraph">
        <b>8.- Pronóstico:</b>
        <div class="text-justify">{{ $atencion->AtencionAlta->Pronostico }}</div>
    </div>

    <!-- RECOMENDACIONES -->
    <div class="paragraph">
        <b>9.- Recomendaciones para el manejo de la enfermedad, problema o condición del paciente que ameritó la hospitalización</b>
        <div class="text-justify">
            {!! nl2br(e($atencion->AtencionAlta->Recomendaciones)) !!}
        </div>
    </div>
    <!-- RECOMENDACIONES -->
    <div class="paragraph">
        <b>10.- Responsable de la atencion</b>
        <span style="margin-right: 20px">
            {{ $atencion->MedicoEgreso->Empleado->ApellidosNombres }}
        </span>
        <span style="margin-right: 20px">
            <b>Colegiatura: </b>
            {{ $atencion->MedicoEgreso->Colegiatura }}
        </span>
    </div>

</body>
</html>

