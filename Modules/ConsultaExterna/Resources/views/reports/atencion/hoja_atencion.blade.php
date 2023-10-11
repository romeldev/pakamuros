@extends('layouts.bootstrap')

@section('content')

<style>
    /* @page { margin: 20px; }
    body { margin: 10px; } */

    body {
        font-size: 12px !important;

        /* font-family: Tahoma !important; */
        /* font-family: Arial !important; */

        /* font-family: Verdana, Geneva, Tahoma, sans-serif !important; */

        /* letter-spacing: 0.7 !important; */
    }
</style>


@php
    $medico = $atencion->MedicoIngreso;
    $paciente = $atencion->Paciente;

    $consulta = $atencion->AtencionCe;

    $datosAdicionales = $atencion->DatosAdicionales;
@endphp

{{-- Datos atencion y paciente --}}
<div class="panel panel-default" style="margin-bottom: 10px">
    <div class="panel-body">
        <div class="row">
            <div class="col-xs-8">
                <span class="text-bold">Médico:</span>
                    {{ $medico->Empleado->ApellidosNombres }}
                    (Colegiatura: {{$medico->Colegiatura}})
                    (RNE: {{$medico->rne}})
                <br>

                <span class="text-bold">Paciente:</span>
                    {{ $paciente->ApellidosNombres }}
                    ({{ $atencion->EdadText }})
                    (H: {{$paciente->NroHistoria}})
                    ({{$atencion->FuenteFinanciamiento->Descripcion}})
                <br>
                <span class="text-bold">Consultorio:</span> {{ $atencion->ServicioIngreso->Nombre }}<br>
            </div>
            <div class="col-xs-4">
                <span class="text-bold">Fecha Consulta:</span> {{ $atencion->FechaIngreso->format('d/m/Y') }} <br>
                {{-- <span class="text-bold">Hora Atencion:</span> {{ $atencion->HoraEgreso }}<br> --}}
                <span class="text-bold">Hora Atencion:</span> {{ $atencion->FechaHoraEgreso? $atencion->FechaHoraEgreso->format('h:i A'): '--:--' }}<br>
                <span class="text-bold">N° Cuenta:</span> {{ $atencion->IdCuenta }}<br>
                <span class="text-bold">Fecha Próxima:</span> {{ $datosAdicionales->ProximaCita? $datosAdicionales->ProximaCita->format('d/m/Y'): '' }}<br>
            </div>
        </div>
    </div>
</div>


{{-- Consulta --}}
<div class="panel panel-default">
    @php
        $recetasFarm = $atencion->RecetasFarm->load([
            'PuntoCarga',
            'Detalles.Item',
            'Detalles.Diagnostico',
        ]);
        $recetasServ = $atencion->RecetasServ->load([
            'PuntoCarga',
            'Detalles.Item',
            'Detalles.Diagnostico',
        ]);

        $pda = $paciente->DatosAdicionales;
    @endphp

    <div class="panel-body">
        <div class="row">
            {{-- Signos Vitales --}}
            <div class="col-xs-12">
                <span class="text-bold">Signos Vitales:</span><br>
                <div class="row">
                    <div class="col-xs-8">
                        <span class="text-bold">P.A:</span>{{ $consulta->TriajePresion }} sistólica/diastólica<br>
                        <span class="text-bold">Temp:</span> {{ $consulta->TriajeTemperatura }} °C<br>
                        <span class="text-bold">F.C:</span> {{ $consulta->TriajeFrecCardiaca }} lpm<br>
                    </div>
                    <div class="col-xs-4">
                        <span class="text-bold">Talla:</span> {{ $consulta->TriajeTalla }} cm <br>
                        <span class="text-bold">Peso:</span> {{ $consulta->TriajePeso }} kg<br>
                        <span class="text-bold">F.R:</span> {{ $consulta->TriajeFrecRespiratoria }} rpm<br>
                        <span class="text-bold">IMC:</span> {{ $consulta->Imc }} <br>
                    </div>
                </div>
            </div>

            {{-- Antecedentes Personales --}}
            <div class="col-xs-12 text-justify">
                <span class="text-bold">Antecedentes Personales:</span><br>
                <span class="text-bold">Quirúrgico:</span>{{ $pda->antecedQuirurgico }} <br>
                <span class="text-bold">Patológico:</span> {{ $pda->antecedPatologico }} <br>
                <span class="text-bold">Alergias:</span> {{ $pda->antecedAlergico }} <br>
                <span class="text-bold">Obstétricos:</span> {{ $pda->antecedObstetrico }} <br>
                <span class="text-bold">Otros:</span> {{ $pda->antecedentes }} <br>
                <span class="text-bold">Ant.Familiares:</span> {{ $pda->antecedFamiliar }} <br>
                <br>
            </div>


            <div class="col-xs-12 text-justify">

                @php
                    $citaMotivo = (array) $consulta->CitaMotivoJson;
                    $examenClinico = (array) $consulta->CitaExamenClinicoJson;

                    // dd($examenClinico)
                @endphp

                <span class="text-bold">Motivo de consulta:</span><br>
                {{ $citaMotivo['MotivoConsulta'] }}<br>
                @if ( isset($citaMotivo['TiempoEnfermedad']) )
                    <span class="text-bold">Tiempo de enfermedad:</span> {{ $citaMotivo['TiempoEnfermedad'] }}<br>
                @endif
                @if ( isset($citaMotivo['Relato']) )
                    <span class="text-bold">Relato:</span> {{ $citaMotivo['Relato'] }}<br>
                @endif
                <br>

                <span class="text-bold">Exámen Clínico:</span><br>
                <div class="text-justify">
                    @foreach (array_keys($examenClinico) as $key)
                        <span class="text-bold">{{$key}}: </span> {{$examenClinico[$key]}}<br>
                    @endforeach
                </div>
                <br>
                

                <span class="text-bold">Diagnósticos CIE-10:</span><br>
                @foreach ($atencion->AtencionDiagnosticos as $atencionDiagnostico)
                    {{ $atencionDiagnostico->Diagnostico->CodigoNombre }}<br>
                @endforeach
                <br>

                <span class="text-bold">Tratamiento:</span><br>
                @foreach ($recetasFarm as $receta)
                    <i style="text-decoration: underline">{{ $receta->PuntoCarga->Descripcion }} - N° Receta: {{ $receta->idReceta }}</i> <br>

                    @foreach ($receta->Detalles as $detalle)
                        ({{ str_pad($detalle->CantidadPedida, 2, '0', STR_PAD_LEFT) }})
                        {{ $detalle->Item->Codigo.' - '.$detalle->Item->Nombre.' '.$detalle->observaciones }} <br>
                    @endforeach
                @endforeach
                <br>

                <span class="text-bold">Solicitudes Médicas:</span><br>
                @foreach ($recetasServ as $receta)

                    @php
                        $puntoCarga = $receta->IdPuntoCarga==22? 'Tomografías/Procedimientos': $receta->PuntoCarga->Descripcion
                    @endphp
                    <i style="text-decoration: underline">{{ $puntoCarga }} - N° Receta: {{ $receta->idReceta }}</i> <br>

                    @foreach ($receta->Detalles as $detalle)
                        ({{ str_pad($detalle->CantidadPedida, 2, '0', STR_PAD_LEFT) }})
                        {{ $detalle->Item->Codigo.' - '.$detalle->Item->Nombre }} <br>
                    @endforeach
                @endforeach
                <br>

                <span class="text-bold">Procedimientos:</span><br>
                @php
                    $ordenesServicios = $atencion->OrdenesServicios()
                        ->where('IdPuntoCarga', App\SIGH\Models\Facturacion\PuntoCarga::CONSUMO_EN_SERVICIO)
                        ->with(['ServiciosDespachos.Producto'])
                        ->get();
                @endphp
                @foreach ($ordenesServicios as $ordenServicio)
                    @foreach ($ordenServicio->ServiciosDespachos as $servicioDespacho)
                        {{ $servicioDespacho->Producto->Codigo.' - '.$servicioDespacho->Producto->Nombre }}<br>
                    @endforeach
                @endforeach
                <br>

                <span class="text-bold">Otros Procedimientos:</span><br>
                @php
                    $solicitudesProcedimientos = $atencion->SolicitudesProcedimientos->load(['Producto']);
                @endphp
                @foreach ($solicitudesProcedimientos as $solicitudProcedimiento)
                    {{ $solicitudProcedimiento->Producto->Codigo.' - '.$solicitudProcedimiento->Producto->Nombre }}<br>
                @endforeach
                <br>

                <span class="text-bold">Interconsultas:</span><br>
                @php
                    $solicitudesEspecialidades = $atencion->SolicitudesEspecialidades()->where('IdEstado', '<>', 0)->get()->load(['Especialidad', 'Diagnostico']);
                @endphp

                @foreach ($solicitudesEspecialidades as $solicitudeEspecialidad)
                    {{ $solicitudeEspecialidad->Especialidad->Nombre.': '.$solicitudeEspecialidad->Diagnostico->CodigoNombre.' - '.$solicitudeEspecialidad->motivo }}<br>
                @endforeach
                <br>

                <span class="text-bold">Observaciones:</span><br>
                {{ $consulta->CitaObservaciones }}<br>
                <br>
            </div>
        </div>
    </div>
</div>


