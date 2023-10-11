@extends('emergencia::layouts.bootstrap')

@section('title')
    Historia
@endsection

@section('content')

@php
    $paciente = $atencion->paciente;
    $triaje = $atencion->triajeIngreso;
    $sv = $triaje->ingreso->signosVitales;

    $sisFiliacion = $atencion->datosAdicionales->sisFiliacion;

    $codigoAsegurado = $sisFiliacion->CodigoAsegurado;

    $blank = '<div style="height:25px; width:100px; background-color:white;"></div>';


    $evolucionCero = $atencion->evolucionCero;

    $sv = $evolucionCero->signoVital?? (object)[];

    $diagnosticosIngreso = $evolucionCero? $evolucionCero->evolucionDiagnosticos: [];

    $tieneAlta = $atencion->TieneAlta;

    // dd($diagnosticosIngreso->toArray());
    // dd($evolucionCero->toArray());
@endphp

<style>

</style>

<div class="row">
    <div class="col-xs-12 text-center text-bold" style="font-size: 18px; margin-bottom: 20px">
        <span>HISTORIA CLINICA DE EMERGENCIA</span>
    </div>

    {{-- Datos Admision --}}
    <div class="col-xs-6">
        <table class="table table-condensed noborder" style="margin-bottom: 0px;">
            <tr>
                <th width="180px;">Cuenta</th>
                <td>{{ $atencion->IdCuenta }}</td>
            </tr>
            <tr>
                <th width="180px;">Financiamiento</th>
                <td>{{ $atencion->FuenteFinanciamiento->Descripcion }}</td>
            </tr>
            <tr>
                <th>Apellidos y Nombres</th>
                <td>{{ $paciente->ApellidosNombres }}</td>
            </tr>
            <tr>
                <th>Fecha Ingreso</th>
                <td>{{ $atencion->FechaIngreso->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <th>Hora Ingreso</th>
                <td>{{ $atencion->HoraIngreso }}</td>
            </tr>
            <tr>
                <th>Consultorio Medico</th>
                <td>{{ $atencion->ServicioIngreso->Nombre }}</td>
            </tr>
            <tr>
                <th>Prioridad</th>
                <td>{{ $atencion->Gravedad->Descripcion }}</td>
            </tr>
            <tr>
                <th>Acompañante</th>
                <td>{{ $atencion->DatosAdicionales->NombreAcompaniante }}</td>
            </tr>
            <tr>
                <th>Codigo del asegurado</th>
                <td>{{ $codigoAsegurado }}</td>
            </tr>
        </table>
    </div>

    {{-- Datos Paciente --}}
    <div class="col-xs-6">
        <table class="table table-condensed noborder" style="margin-bottom: 0px">
            <tr>
                <th width="140px;">Nro Historia</th>
                <td>{{ $paciente->NroHistoriaClinica }}</td>
            </tr>
            <tr>
                <th>{{ $paciente->DocIdentidad->Descripcion }}</th>
                <td>{{ $paciente->NroDocumento }}</td>
            </tr>
            <tr>
                <th>Sexo</th>
                <td>{{ $paciente->Sexo->Descripcion }}</td>
            </tr>
            <tr>
                <th>Edad</th>
                <td>{{ $paciente->EdadText }}</td>
            </tr>
            <tr>
                <th>F.Nacimiento</th>
                <td>{{ $paciente->FechaNacimiento? $paciente->FechaNacimiento->format('d/m/Y'): null }}</td>
            </tr>

            <tr>
                <th>Telefono</th>
                <td>{{ $paciente->Telefono }}</td>
            </tr>

            <tr>
                <th>Ubigeo</th>
                <td>{{ $paciente->UbigeoDomicilio }}</td>
            </tr>
            <tr>
                <th>C.Poblado</th>
                <td>{{ $paciente->CentroPobladoDomicilio->Nombre }}</td>
            </tr>
            <tr>
                <th>Direccion</th>
                <td>{{ $paciente->DireccionDomicilio }}</td>
            </tr>

        </table>
    </div>
</div>

<div class="row page">
    {{-- ANAMNESIS --}}
    <div class="col-sm-12" style="padding-top: 20px">
        <b>ANAMNESIS/ EMFERMEDAD ACTUAL</b>

        @if ($evolucionCero)
            <br>
            @if ($evolucionCero->Motivo)
                <b>Motivo de Consulta:</b> {{ $evolucionCero->Motivo }}<br>
            @endif
            @if($evolucionCero->TiempoEnfermedad)
                <b>Tiempo de Enfermedad:</b> {{ $evolucionCero->TiempoEnfermedad }}<br>
            @endif
            @if($evolucionCero->Relato)
                <b>Relato:</b> {{ $evolucionCero->Relato }}<br>
            @endif
            @if($evolucionCero->Antecedentes)
                <b>Antecedentes:</b> {{ $evolucionCero->Antecedentes }}<br>
            @endif
            <br>
        @else
            <table class="table table-condensed" style="margin-top: 0px">
                <tr><td>{!! $blank !!}</td></tr>
                <tr><td>{!! $blank !!}</td></tr>
                <tr><td>{!! $blank !!}</td></tr>
                <tr><td>{!! $blank !!}</td></tr>
                <tr><td></td></tr>
            </table>
        @endif
    </div>

    {{-- ANTECEDENTES IMPORTANTES --}}
    <div class="col-xs-12" style="margin-top: 0x">
        <div class="row">
            <div class="col-xs-6" style="padding-top: 20px">
                <b>ANTECEDENTES IMPORTANTES</b>
            </div>

            <div class="col-xs-6">
                <b>RAMS(<span style="padding-left: 40px;"></span>)</b><br>
                <b>TRANSFUSIONES(<span style="padding-left: 40px;"></span>)</b>
            </div>
            <div class="col-xs-12">
                @if ($evolucionCero && $evolucionCero->Antecedentes)
                    @if($evolucionCero->Antecedentes)
                        {{ $evolucionCero->Antecedentes }}<br>
                    @endif
                    <br>
                @else
                    <table class="table table-condensed" style="margin-bottom: 0px">
                        <tr><th>MEDICOS:</th></tr>
                        <tr><td>{!! $blank !!}</td></tr>
                        <tr><th>QX:</th></tr>
                        <tr><td>{!! $blank !!}</td></tr>
                    </table>
                @endif
            </div>
        </div>
    </div>

    {{-- SIGNOS VITALES --}}
    <div class="col-xs-12" style="margin-bottom: 20px">
        <b>SIGNOS VITALES</b>
        <table class="table table-bordered table-condensed" style="margin-bottom: 0px">
            <tr>
                <th width="14%" class="text-center">PA</th>
                <th width="14%" class="text-center">FC</th>
                <th width="14%" class="text-center">FR</th>
                <th width="14%" class="text-center">SAT.02</th>
                <th width="14%" class="text-center">TEMP</th>
                <th width="14%" class="text-center">PESO</th>
                <th width="14%" class="text-center">TALLA</th>
            </tr>
            <tr>
                <td class="text-center">{!! $sv->Presion?? $blank !!}</td>
                <td class="text-center">{!! $sv->Fc?? $blank!!}</td>
                <td class="text-center">{!! $sv->Fr?? $blank!!}</td>
                <td class="text-center">{!! $sv->Sato2?? $blank!!}</td>
                <td class="text-center">{!! $sv->Temp?? $blank!!}</td>
                <td class="text-center">{!! $sv->Peso?? $blank!!}</td>
                <td class="text-center">{!! $sv->Talla?? $blank!!}</td>
            </tr>
        </table>
    </div>

    {{-- EXAMEN FISICO --}}
    <div class="col-xs-12" style="margin-bottom: 20px">
        <b>EXAMEN FISICO</b>
        @if ($evolucionCero && $evolucionCero->EFGeneral)
            <br>
            @if ($evolucionCero->EFGeneral)
                <b>General:</b> {{ $evolucionCero->EFGeneral }}<br>
            @endif
            @if ($evolucionCero->EFRespiratorio)
                <b>Respiratorio:</b> {{ $evolucionCero->EFRespiratorio }}<br>
            @endif
            @if ($evolucionCero->EFCardiovascular)
                <b>Cardiovascular:</b> {{ $evolucionCero->EFCardiovascular }}<br>
            @endif
            @if ($evolucionCero->EFAbdomen)
                <b>Abdomen:</b> {{ $evolucionCero->EFAbdomen }}<br>
            @endif
            @if ($evolucionCero->EFNeurologico)
                <b>Neurologico:</b> {{ $evolucionCero->EFNeurologico }}<br>
            @endif
            @if ($evolucionCero->EFGenitourinario)
                <b>Genitourinario:</b> {{ $evolucionCero->EFGenitourinario }}<br>
            @endif
            @if ($evolucionCero->EFLocomotor)
                <b>Locomotor:</b> {{ $evolucionCero->EFLocomotor }}<br>
            @endif
            @if ($evolucionCero->Otros)
                <b>Otros:</b> {{ $evolucionCero->Otros }}<br>
            @endif
            <br>
        @else
            <table class="table table-condensed" style="margin-bottom: 0px">
                <tr><td>{!! $blank !!}</td></tr>
                <tr><td>{!! $blank !!}</td></tr>
                <tr><td>{!! $blank !!}</td></tr>
                <tr><td>{!! $blank !!}</td></tr>
                <tr><td></td></tr>
            </table>
        @endif
    </div>

    {{-- DIAGNOSTICOS DE INGRESO --}}

    @php
        // $diagnosticosIngreso = [];
        // if($atencion->IdServicioIngreso == 299 || $atencion->IdServicioIngreso == 1359) {
        //     $diagnosticosIngreso = $atencion->AtencionDiagnosticosIngreso;
        // }
        $diagnosticosIngreso = $atencion->atencionDiagnosticos->where('IdClasificacionDx', 3);
    @endphp
    <div class="col-xs-12" style="margin-bottom: 20px">
        <table class="table table-bordered table-condensed" style="margin-bottom: 0px">
            <tr>
                <th>DIAGNOSTICOS DE INGRESO</th>
                <th width="30px" class="text-center">D</th>
                <th width="30px" class="text-center">P</th>
                <th width="30px" class="text-center">R</th>
                <th width="100px" class="text-center">CIE-10</th>
            </tr>

            @if (count($diagnosticosIngreso))
                @foreach ($diagnosticosIngreso as $key => $AtencionDiagnostico)
                    <tr>
                        <td>
                            <b style="margin-right: 10px">DX{{ $key+1 }}:</b>
                            {{ $AtencionDiagnostico->Diagnostico->Descripcion }}
                        </td>
                        <td class="text-center">{{ $AtencionDiagnostico->subClasificacionDx->Descripcion=='Definitivo'? 'x': '' }}</td>
                        <td class="text-center">{{ $AtencionDiagnostico->subClasificacionDx->Descripcion=='Presuntivo'? 'x': '' }}</td>
                        <td class="text-center">{{ $AtencionDiagnostico->subClasificacionDx->Descripcion=='Repetitivo'? 'x': '' }}</td>
                        <td class="text-center">{{ $AtencionDiagnostico->Diagnostico->Codigo }}</td>
                    </tr>
                @endforeach
            @else
                @for ($i = 1; $i <= 4; $i++)
                    <tr>
                        <td><b style="margin-right: 10px">DX{{ $i }}:</b></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                @endfor
            @endif

        </table>
        <div class="text-right">
            <i>D = (Definitivo) P = (Presuntivo) R = (Repetitivo)</i>
        </div>
    </div>
</div>

<div class="row">
    {{-- EXAMEN AUXILIARES --}}
    <div class="col-sm-12" style="margin-bottom: 20px">
        <b>EXAMEN AUXILIARES (LABORATORIO, IMAGENES)</b>

        @php
            $recetaServDetalles = $atencion->recetasDetallesServ()
                ->with(['Item', 'Receta.PuntoCarga'])
                ->orderBy('idReceta')
                ->get();
            // dd($recetaServDetalles->toArray());
        @endphp

        <table class="table table-condensed" style="margin-bottom: 0px">
            <thead>
                <tr>
                    <th width="120px">FECHA</th>
                    <th>DESCRIPCION</th>
                    <th>AREA</th>
                </tr>
            </thead>
            <tbody>

                @if (count($recetaServDetalles))
                    @foreach ($recetaServDetalles as $detalle)
                        <tr>
                            <td>{{ $detalle->Receta->FechaReceta->format('d/m/Y')}}</td>
                            <td>{{ $detalle->Item->Nombre}}</td>
                            <td>{{ $detalle->Receta->PuntoCarga->Descripcion}}</td>
                        </tr>
                    @endforeach
                @else
                @for ($i = 1; $i <= 4; $i++)
                    <tr>
                        <td>{!! $blank !!}</td>
                        <td></td>
                        <td></td>
                    </tr>
                @endfor
                @endif
            </tbody>
        </table>
    </div>

    {{-- TRATAMIENTO --}}
    <div class="col-sm-12" style="margin-bottom: 20px">
        <b>TRATAMIENTO:</b>
        @if ($tieneAlta && $atencion->DatosAdicionalesAlta->RecomendacionesyTratamiento)
            <br>
            <span>
                {!! nl2br(e($atencion->DatosAdicionalesAlta->RecomendacionesyTratamiento)) !!}
            </span>
        @else
            <table class="table table-condensed" style="margin-bottom: 0px">
                <tr><td>{!! $blank !!}</td></tr>
                <tr><td>{!! $blank !!}</td></tr>
                <tr><td>{!! $blank !!}</td></tr>
                <tr><td>{!! $blank !!}</td></tr>
                <tr><td>{!! $blank !!}</td></tr>
                <tr><td></td></tr>
            </table>
        @endif
    </div>

    {{-- INTERCONSULTAS --}}
    <div class="col-sm-12" style="margin-bottom: 20px">
        <b>INTERCONSULTAS SOLICITADAS/REALIZADAS</b>
        @php
            $interconsultas = $atencion->interconsultas()
                ->with(['MotivoInterconsulta', 'EspecialidadSolicitada'])
                ->orderBy('FechaSolicitud')
                ->get();
            // dd($interconsultas->toArray());

            // $interconsultas = [];

            // EstadoItemA
        @endphp

        <table class="table table-condensed" style="margin-bottom: 0px">
            <thead>
                <tr>
                    <th width="120px">FECHA</th>
                    <th>ESPECIALIDAD</th>
                    <th>MOTIVO</th>
                </tr>
            </thead>
            <tbody>
                @if (count($interconsultas))
                    @foreach ($interconsultas as $interconsulta)
                        <tr>
                            <td>{{ $interconsulta->FechaSolicitud->format('d/m/Y')}}</td>
                            <td>{{ $interconsulta->EspecialidadSolicitada->Nombre}}</td>
                            <td>{{ $interconsulta->MotivoInterconsulta->Descripcion}}</td>
                        </tr>
                    @endforeach
                @else
                @for ($i = 1; $i <= 2; $i++)
                    <tr>
                        <td>{!! $blank !!}</td>
                        <td>{!! $blank !!}</td>
                        <td>{!! $blank !!}</td>
                    </tr>
                @endfor
                @endif
            </tbody>
        </table>
    </div>

    {{-- PROCEDIMIENTOS MEDICOS --}}
    <div class="col-sm-12" style="margin-bottom: 20px">
        <b>PROCEDIMIENTOS MEDICOS - QUIRURGICOS QUE SE REALIZARON:</b>
        @if ($tieneAlta && $atencion->DatosAdicionalesAlta->ProcQuirurgicos)
            <br>
            <span>
                {!! nl2br(e($atencion->DatosAdicionalesAlta->ProcQuirurgicos)) !!}
            </span>
        @else
            <table class="table table-condensed" style="margin-bottom: 0px">
                <tr><td>{!! $blank !!}</td></tr>
                <tr><td>{!! $blank !!}</td></tr>
                <tr><td>{!! $blank !!}</td></tr>
                <tr><td></td></tr>
            </table>
        @endif
    </div>

    {{-- DIAGNOSTICOS EGRESO --}}
    <div class="col-xs-12" style="margin-bottom: 20px">
        @php
            $diagnosticosAlta = $atencion->atencionDiagnosticos->where('IdClasificacionDx', 3);
            // dd($diagnosticosAlta->toArray());
        @endphp
        <table class="table table-bordered table-condensed" style="margin-bottom: 0px">
            <tr>
                <th>DIAGNOSTICOS DE EGRESO</th>
                <th width="30px" class="text-center">D</th>
                <th width="30px" class="text-center">P</th>
                <th width="30px" class="text-center">R</th>
                <th width="100px" class="text-center">CIE-10</th>
            </tr>

            @if (count($diagnosticosAlta))
                @foreach ($diagnosticosAlta as $key => $AtencionDiagnostico)
                    <tr>
                        <td>
                            <b style="margin-right: 10px">DX{{ $key+1 }}:</b>
                            {{ $AtencionDiagnostico->Diagnostico->Descripcion }}
                        </td>
                        <td class="text-center">{{ $AtencionDiagnostico->subClasificacionDx->Descripcion=='Definitivo'? 'x': '' }}</td>
                        <td class="text-center">{{ $AtencionDiagnostico->subClasificacionDx->Descripcion=='Presuntivo'? 'x': '' }}</td>
                        <td class="text-center">{{ $AtencionDiagnostico->subClasificacionDx->Descripcion=='Repetitivo'? 'x': '' }}</td>
                        <td class="text-center">{{ $AtencionDiagnostico->Diagnostico->Codigo }}</td>
                    </tr>
                @endforeach
            @else
                @for ($i = 1; $i <= 3; $i++)
                    <tr>
                        <td><b style="margin-right: 10px">DX{{ $i }}:</b></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                @endfor
            @endif

        </table>
        <div class="text-right">
            <i>D = (Definitivo) P = (Presuntivo) R = (Repetitivo)</i>
        </div>
    </div>


    {{-- DESTINO DE EGRESADO --}}
    <div class="col-sm-12" style="margin-bottom: 20px">


       @php

        //    dd($atencion->IdTipoAlta, $atencion->TipoAlta);
       @endphp

        @if ($tieneAlta)
            <div class="row">
                <div class="col-xs-6">
                    <b>DESTINO DE EGRESADO:</b><br>
                    {{ $atencion->DestinoAtencion->Descripcion}} <br>
                </div>
                <div class="col-xs-6">
                    <b>Fecha Alta:</b><br>
                    {{ $tieneAlta? $atencion->FechaHoraEgreso->format('d/m/Y h:m'): null }} <br>
                </div>
                <div class="col-xs-6">
                    <b>TIPO DE ALTA:</b><br>
                    {{ $atencion->TipoAlta->Descripcion}} <br>
                </div>
                <div class="col-xs-6">
                    <b>CONDICION DE ALTA:</b><br>
                    {{ $atencion->CondicionAlta->Descripcion}} <br>
                </div>
            </div>
        @else
            <table class="table table table-condensed" style="margin-bottom: 0px">
                <tr>
                    <th>DESTINO DE EGRESADO</th>
                    <th></th>
                    <th width="150px" class="text-center">Fecha de alta</th>
                    <th width="100px" class="text-center">Hora</th>
                </tr>

                <tr>
                    <th>( ) A su casa</th>
                    <td>( ) Citado</td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <th>( ) Observacion</th>
                    <td>( ) N° Cama</td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <th>( ) Hospitalizacion</th>
                    <td>( ) N° Cama</td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <th>( ) Sala de Operaciones</th>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <th>( ) Contrareferencia</th>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <th>( ) Fuga</th>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <th>( ) Retiro Voluntario</th>
                    <td></td>
                    <td>( ) Llego Cadaver</td>
                    <td></td>
                </tr>
                <tr>
                    <th>( ) Morgue</th>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            </table>
        @endif

    </div>


    <div class="col-sm-12 text-center" style="margin-top: 80px">
        <span class="text-bold" style="border-top: 1px solid black;">
            Firma y Sello Médico Responsable Alta Médica
        </span>
    </div>
</div>
@endsection

<style>
    th, td {
        padding: 2px !important;
    }
</style>

{{-- <script type="text/javascript">
    window.onload = function() { window.print(); }
</script> --}}
