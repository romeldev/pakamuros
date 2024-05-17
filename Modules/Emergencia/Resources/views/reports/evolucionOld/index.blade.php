@extends('emergencia::layouts.bootstrap')

@section('content')

@php
    $atencion = $evolucion->atencion;
    $paciente = $atencion->paciente;
    $sisFiliacion = $atencion->datosAdicionales->sisFiliacion;
    $codigoAsegurado = $sisFiliacion->CodigoAsegurado;

    $blank = '<div style="height:25px; width:100px; background-color:white;"></div>';
@endphp

<style>

</style>

<div class="container">
    <div class="row">

        {{-- DIAGNOSTICOS --}}
        <div class="col-sm-12">
            <div class="panel panel-default" >
                <div class="panel-heading text-center">HISTORIA CLINICA DE EMERGENCIA</div>
                <div class="panel-body">
                    <div class="row">
                        {{-- CUENTA --}}
                        <div class="col-xs-6">
                            <table width="100%" style="margin-bottom: 0px;">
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
                        {{-- PACIENTE --}}
                        <div class="col-xs-6">
                            <table width="100%" style="margin-bottom: 0px">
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
                </div>
            </div>
        </div>


        {{-- DIAGNOSTICOS --}}
        <div class="col-sm-12">
            <div class="panel panel-default" >
                <div class="panel-heading">DIAGNÓSTICOS</div>
                <div class="panel-body" style="padding: 0">
                    <table class="table table-condensed" style="margin-bottom: 0">
                        <thead>
                            <tr>
                                <th width="100">CÓDIGO</th>
                                <th>DESCRIPCIÓN</th>
                                <th>TIPO</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($evolucion->evolucionDiagnosticos as $evolucionDiagnostico)
                                <tr>
                                    <td>{{ $evolucionDiagnostico->Diagnostico->Codigo }}</td>
                                    <td>{{ $evolucionDiagnostico->Diagnostico->Descripcion }}</td>
                                    <td>{{ $evolucionDiagnostico->SubClasificacionDx->Descripcion }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- EXAMENES AUXILIARES --}}
        <div class="col-sm-12">
            <div class="panel panel-default" >
                <div class="panel-heading">EXAMENES AUXILIARES</div>
                <div class="panel-body" style="padding: 0">
                    <table class="table table-condensed" style="margin-bottom: 0">
                        <thead>
                            <tr>
                                <th width="100">CÓDIGO</th>
                                <th>DESCRIPCIÓN</th>
                                <th>AREA</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($evolucion->recetasServ as $recetaServ)
                                @foreach ($recetaServ->Detalles as $detalle)
                                    <tr>
                                        <td>{{ $detalle->Item->Codigo }}</td>
                                        <td>{{ $detalle->Item->Nombre }}</td>
                                        <td>{{ $recetaServ->PuntoCarga->Descripcion }}</td>
                                    </tr>
                                @endforeach

                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- MEDICAMENTOS --}}
        <div class="col-sm-12">
            <div class="panel panel-default" >
                <div class="panel-heading">MEDICAMENTOS</div>
                <div class="panel-body" style="padding: 0">
                    <table class="table table-condensed" style="margin-bottom: 0">
                        <thead>
                            <tr>
                                <th width="100">CÓDIGO</th>
                                <th>DÉSCRIPCION</th>
                                <th>VÍA</th>
                                <th>DOSIS</th>
                                <th>FRECUENCIA</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($evolucion->recetasFarm as $recetaFarm)
                                @foreach ($recetaFarm->Detalles as $detalle)
                                    <tr>
                                        <td>{{ $detalle->Item->Codigo }}</td>
                                        <td>{{ $detalle->Item->Nombre }}</td>
                                        <td>{{ $detalle->Via->Descripcion }}</td>
                                        <td class="text-center">{{ $detalle->Dosis->NumeroDosis }}</td>
                                        <td>{{ $detalle->Frecuencia }}</td>
                                    </tr>
                                @endforeach

                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- DIETA --}}
        <div class="col-sm-12">
            <div class="panel panel-default" >
                <div class="panel-heading">DIETAS</div>
                <div class="panel-body" style="padding: 0">
                    <table class="table table-condensed" style="margin-bottom: 0">
                        <thead>
                            <tr>
                                <th width="100">TIPO</th>
                                <th>DIETA/</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($evolucion->evolucionDietas as $evolucionDietas)
                                <tr>
                                    <td>{{ $evolucionDietas->TipoRacion->Descripcion }}</td>
                                    <td>{{ $evolucionDietas->DietaDescripcion }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- INTERCONSULTAS --}}
        <div class="col-sm-12">
            <div class="panel panel-default" >
                <div class="panel-heading">INTERCONSULTAS</div>
                <div class="panel-body" style="padding: 0">
                    <table class="table table-condensed" style="margin-bottom: 0">
                        <thead>
                            <tr>
                                <th>Especialidad</th>
                                <th>Motivo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($evolucion->evolucionInterconsultas as $evolucionInterconsulta)
                                <tr>
                                    <td>{{ $evolucionInterconsulta->EspecialidadSolicitada->Nombre }}</td>
                                    <td>{{ $evolucionInterconsulta->MotivoInterconsulta->Descripcion }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>



    </div>
</div>
@endsection

<style>
    th, td {
        /* padding: 2px !important; */
    }
</style>
