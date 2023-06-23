@extends('emergencia::layouts.bootstrap')

@section('content')

<style>
    @page { margin: 20px; }
    body { margin: 10px; }

    body {
        font-size: 12px !important;
    }

</style>

@php

    $receta->load([
        'Detalles.Diagnostico',
        'Detalles.Item',
    ]);

    $paciente = $receta->paciente;

    $atencion = $receta->Atencion;

    $codigoAsegurado = $atencion->DatosAdicionales->SisFiliacion->CodigoAsegurado;

    $servicio = $receta->Evolucion->Servicio;

    $diagnosticos = $receta->Detalles->pluck('Diagnostico')->unique('Codigo')->values();
@endphp
    <div class="row">
        <div class="col-xs-7">
            <div class="panel panel-default">
                <div class="panel-body">
                    <div class="row text-center">
                        <div class="col-xs-4">
                            <img src="{{url('/img/logo/logo-digesa2.png')}}" alt="logo" height="50px">
                        </div>
                        <div class="col-xs-4">
                            <span class="receta-codigo">N° {{ $receta->idReceta }}</span>
                        </div>
                        <div class="col-xs-4">
                            <img src="http://sgh.hospitaljaen.gob.pe/img/logo/logo.png" alt="logo" height="50px">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xs-12 text-bold text-center">
                            RECETA ÚNICA ESTANDARIZADA
                        </div>
                    </div>

                    <div class="row mt-20">
                        <div class="col-xs-6">
                            <b>Paciente:</b> {{$paciente->ApellidosNombres}} <br>
                            <b>F.Nacimiento:</b> {{ $paciente->FechaNacimiento? $receta->Paciente->FechaNacimiento->format('d/m/Y') : '' }}<br>
                            <b>{{$paciente->DocIdentidad->Descripcion}}:</b> {{ $paciente->NroDocumento }} <br>
                            <b>Historia:</b> {{$paciente->NroHistoriaClinica }} <br>
                            <b>Cuenta:</b> {{$atencion->IdCuenta }}
                        </div>
                        <div class="col-xs-6">
                            <b>Financiamiento:</b> {{ $atencion->FuenteFinanciamiento->Descripcion }} <br>
                            <b>Atencion:</b> {{ $atencion->TipoServicio->Descripcion }} <br>
                            <b>Consultorio:</b> {{ $servicio->Nombre }} <br>
                            <b>Código del SIS:</b> {{$codigoAsegurado}} <br>
                            <b>N° FUA Atención:</b>
                        </div>
                    </div>

                    <div class="row mt-20">
                        <div class="col-xs-12">
                            <table class="table table-condensed table-bordered" style="margin-bottom: 5px;">
                                <thead>
                                    <tr style="background: #2B547D; color: white">
                                        <td class="th-center">N°</td>
                                        <td class="th-center">DX</td>
                                        <td class="th-center">CÓDIGO</td>
                                        <td class="th-center">DESCRIPCIÓN</td>
                                        {{-- <td class="th-center">MEDICAMENTO O DISPOSITIVO MEDICO</td> --}}
                                        <td class="th-center">CONCENTRACIÓN</td>
                                        <td class="th-center">FF</td>
                                        <td class="th-center">CANT</td>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($receta->Detalles as $key => $detalle)
                                        <tr class="text-center">
                                            <td>{{ $key+1 }}</td>
                                            <td>{{$detalle->Diagnostico->Codigo }}</td>
                                            <td>{{ $detalle->Item->Codigo }}</td>
                                            <td class="text-left">{{ $detalle->Item->Denominacion }}</td>
                                            <td>{{ $detalle->Item->Concentracion }}</td>
                                            <td>{{ $detalle->Item->FormaFarmaceutica }}</td>
                                            <td>{{ $detalle->CantidadPedida }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="row mt-20">
                        <div class="col-xs-12 text-cursive">
                            <b>Diagnósticos:</b>
                            <ol style="padding: 0; margin:0; list-style-type: none;">
                                @foreach ($diagnosticos as $key => $dx)
                                    <li>{{ $dx->Codigo }}: {{$dx->Descripcion}}</li>
                                @endforeach
                            </ol>
                        </div>
                    </div>

                    <div class="row mt-20">
                        <div class="col-xs-12 text-bold">Datos del Acompañante o Personal de Salud:</div>
                        {{-- <div class="col-xs-12">
                            <br>
                        </div> --}}
                        {{-- <div class="col-xs-12">Nombre:</div> --}}
                        {{-- <div class="col-xs-12">Direccion:</div>
                        <div class="col-xs-6">DNI:</div>
                        <div class="col-xs-6">Celular:</div> --}}
                    </div>

                    <div class="row" style="margin-top: 60px;">
                        <div class="col-xs-4 text-bold text-center">
                            {{-- <span class="firma">
                                {{ $receta->Medico->Empleado->ApellidosNombres }}
                            </span>
                            <br> --}}
                            ______________________ <br>
                            {{ $receta->Medico->Empleado->ApellidosNombres }} <br>
                            N° Colegiatura: {{ $receta->Medico->Colegiatura }}
                        </div>
                        <div class="col-xs-4 text-bold text-center">
                            ______________________ <br>
                            Responsable de Farmacia
                            {{-- <span class="firma">
                                Responsable de Farmacia
                            </span> --}}
                        </div>
                        <div class="col-xs-4 text-bold text-center">
                            ______________________ <br>
                            Firma del Padre o Apoderado
                            {{-- <span class="firma">
                                Firma del Padre o Apoderado
                            </span> --}}
                        </div>
                    </div>

                    <div class="row" style="margin-top: 20px;">
                        <div class="col-xs-6">Fecha de Atencion: {{$receta->FechaReceta->format('d/m/Y')}}</div>
                        <div class="col-xs-6 text-right">Valida Hasta: {{$receta->fechaVigencia->format('d/m/Y')}}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xs-5">
            <div class="panel panel-default">
                <div class="panel-body">

                    <div class="row text-center">
                        <div class="col-xs-6">
                            <img src="http://sgh.hospitaljaen.gob.pe/img/logo/logo.png" alt="logo" height="50px">
                        </div>
                        <div class="col-xs-6">
                            <span class="receta-codigo">N° {{ $receta->idReceta }}</span>
                        </div>
                    </div>

                    <div class="row mt-20">
                        <div class="col-xs-12 text-bold text-center">
                            RECETA ÚNICA ESTANDARIZADA
                        </div>
                        <div class="col-xs-12 text-bold text-center" style="margin-top: 10px;">
                            <span class="title-indicaciones">INDICACIONES</span>
                        </div>
                    </div>

                    <div class="row mt-20">
                        <div class="col-xs-12">
                            <b>Paciente:</b> {{$paciente->ApellidosNombres }}
                        </div>
                    </div>

                    <div class="row mt-20">
                        <div class="col-xs-12">
                            <span class="text-bold">Medicamentos: </span>
                            <ol style="padding-left: 14px;">
                                @foreach ($receta->Detalles->where('Item.TipoProducto', 0) as $key => $detalle)
                                    <li>{{ $detalle->Indicacion }}</li>
                                @endforeach
                            </ol>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xs-12 text-center text-bold" style="margin-top: 50px">
                            <span class="firma">
                                {{ $receta->Medico->Empleado->ApellidosNombres }}
                            </span>
                            <br>
                            N° Colegiatura: {{ $receta->Medico->Colegiatura }}
                        </div>
                    </div>

                    <div class="row mt-20">
                        <div class="col-xs-6">Fecha indicada: {{$receta->FechaReceta->format('d/m/Y')}}</div>
                        <div class="col-xs-6 text-right">Valida Hasta: {{$receta->fechaVigencia->format('d/m/Y')}}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        body {
            color: #2B547D;
        }

        .title-indicaciones {
            background: #2B547D;
            padding: 5px;
            color: white;
        }

        .digesa-container {
            display: flex;
        }

        .digesa-logo {
            border: 2px solid #2B547D;
            width: 40px;
            height: 35px;
        }

        .digesa-text {
            color: #2B547D;
            /* texto en negrita */
            font-weight: bold;
            /* texto centrado */
            text-align: center;
            /* tamaño de texto */
            font-size: 8px;
            /* ocupa el espacio restante */
            flex: 1;
        }

        .receta-codigo {
            font-size: 20px;
            font-weight: bold;
            color: #C8915E;
        }

        .th-center {
            text-align: center;
            /* alinear texto verticalmente al centro en un <th>*/
            vertical-align: middle !important;
            font-weight: bold;
        }

        .firma {
            border-top: 1px solid #2B547D;
            padding-top: 5px;
        }

        .mt-20 {
            margin-top: 20px;
        }
    </style>
@endsection
