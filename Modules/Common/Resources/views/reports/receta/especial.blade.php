@extends('emergencia::layouts.bootstrap')


@section('title')
    Receta Medica
@endsection

@section('content')

<style>
    @page { margin: 20px; }
    body { margin: 10px; }

    body {
        font-size: 12px !important;
    }

</style>

@php
    $title = "RECETA MÉDICA ESPECIAL PARA ESTUPEFACIENTES";
    $receta->load([
        'Detalles.Diagnostico',
        'Detalles.Item',
    ]);

    $paciente = $receta->paciente;

    $atencion = $receta->Atencion;

    $codigoAsegurado = $atencion->DatosAdicionales->SisFiliacion->CodigoAsegurado;

    $servicio = null;

    if($atencion->IdTipoServicio == 1){ // consulta externa
        $servicio = $receta->Servicio;
    }

    if(in_array($atencion->IdTipoServicio,[2,3])){ // emergencia y hospi
        $servicio = $receta->Evolucion->Servicio;
    }
    $logoHospital = logoHospital('base64');

    $diagnosticos = $receta->Detalles->pluck('Diagnostico')->unique('Codigo')->values();
    ($headerPage = \App\Helpers\PDFHelper::getDatosEncabezadoPdf());

@endphp
    <div class="row">
    <!--div><p style="font-size: 8px">Los medicamentos deben consignar obligatoriamente su Denominación Común Internacional (DCI), Constituye una infracción sancionable con una amonestación o una multa de hasta
dos (2)(UIT), Según Art.6° del D.S. N° 019-2001-SA. (Establecen disposiciones para el acceso a la información sobre precios y denominación común de medicamentos).</p></div-->
        <div class="col-xs-7">
            <!--img src="{{ imgInline('img/rotulo.png') }}" alt="no-dx" style="float: left; max-height: 700px; margin-right: 15px;"-->
            <div class="panel panel-default">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-xs-4">
                            @if ($logoHospital)
                                <img src="{{ $logoHospital }}" alt="Logo" height="60px" style="margin-top: -10px;">
                            @endif
                        </div>
                        {{-- <div class="col-xs-4 margin-left: 60px;; text-center "> --}}
                            <div  class="col-xs-8 d-flex flex-column justify-content-center" style="font-size: 12px; text-align: right;">
                            <strong class="title">{{ $headerPage->nombre_establecimiento }}</strong> <br>
                            <span class="">RUC: {{ $headerPage->ruc }}</span> <br>
                            {{-- <span class="">{{ $headerPage->direccion }}</span> <br> --}}
                            <span class="single-line;" style="white-space: nowrap;  margin-left: -55px;">{{ $headerPage->direccion }}</span> <br>
                        </div>
                        {{-- </td> --}}
                        {{-- <div class="col-xs-4 text-right">
                            <span class="receta-codigo">N° {{ $receta->idReceta }}</span>
                        </div> --}}
                    </div><br>

                    <div class="row">
                        <div class="col-xs-12 text-bold text-center">
                            {{ $title }}
                        </div>
                        <div class="col-xs-12 text-bold text-center">
                            <span class="receta-codigo"> {{ $receta->RecetaEspecialCorrelativo }}</span>
                            
                        </div>
                        <div class="col-xs-12 text-bold text-right">
                            <span>RUE: {{ $receta->idReceta }}</span>
                        </div>
                    </div>

                    <div class="row mt-20">
                        <div class="col-xs-6">
                            <b>Paciente:</b> {{$paciente->ApellidosNombres}} <br>
                            <b>F.Nacimiento:</b> {{ $paciente->FechaNacimiento? $receta->Paciente->FechaNacimiento->format('d/m/Y') : '' }}<br>
                            <b>Edad:</b> {{ $paciente->FechaNacimiento ? \Carbon\Carbon::parse($paciente->FechaNacimiento)->age . ' años' : '' }}<br>

                            <b>{{$paciente->DocIdentidad->Descripcion}}:</b> {{ $paciente->NroDocumento }} <br>
                            <b>Historia:</b> {{$paciente->NroHistoriaClinica }} <br>
                            <b>Cuenta:</b> {{$atencion->IdCuenta }}
                        </div>
                        <div class="col-xs-6">
                            <b>Financiamiento:</b> {{ $atencion->FuenteFinanciamiento->Descripcion }} <br>
                            <b>Atencion:</b> {{ $atencion->TipoServicio->Descripcion }} <br>
                            <b>Consultorio:</b> {{ $servicio->Nombre }} <br>
                            <b>Código del SIS:</b> {{$codigoAsegurado}} <br>
                            <b>Teléfono:</b> {{ $paciente->Telefono}}
                        </div>
                    </div>
                    <b>Direción:</b> {{ $paciente->DireccionDomicilio}}

                    <div class="row mt-20">
                        <div class="col-xs-12">
                            <table class="table table-condensed table-bordered" style="margin-bottom: 5px;">
                                <thead>
                                    <tr style="background: #2B547D; color: white">
                                        <td class="th-center">N°</td>
                                        <td class="th-center">DX</td>
                                        <td class="th-center">CÓDIGO</td>
                                        <td class="th-center">NOMBRE DEL MEDICAMENTO EN DENOMINACIÓN COMÚN INTERNACIONAL</td>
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
                        <div class="col-xs-12 text-bold">
                            Datos del Acompañante o Personal de Salud: <br>
                            <br>
                            <hr class="sign-line">
                            <br>
                        </div>
                    </div>

                    <div class="row mt-20">
                        <div class="col-xs-4 text-bold text-center">
                            <hr class="sign-line">
                            {{ $receta->Medico->Empleado->ApellidosNombres }} <br>
                            N° Colegiatura: {{ $receta->Medico->Colegiatura }}
                        </div>
                        <div class="col-xs-4 text-bold text-center">
                            <hr class="sign-line">
                            Químico Farmacéutico
                            {{-- <span class="firma">
                                Responsable de Farmacia
                            </span> --}}
                        </div>
                        <div class="col-xs-4 text-bold text-center">
                            <hr class="sign-line">
                            Recibí Conforme<br>
                            DNI:............................<br>
                            CEL:............................<br>
                            {{-- <span class="firma">
                                Firma del Padre o Apoderado
                            </span> --}}
                        </div>
                    </div>

                    <div class="row" style="margin-top: 20px;">
                        <div class="col-xs-6">Fecha de Atencion: {{$receta->FechaReceta->format('d/m/Y')}}</div>
                        <div class="col-xs-6 text-right">Valida Hasta: {{$receta->fechaVigencia->format('d/m/Y')}}</div>
                    </div>
                    <!--div class="row mt-12">
                        <div class="col-xs-6"><strong>Leyenda (tabletas)</strong><br>
                            <ul>
                                <li>Morfina sulfato 30 mg acción corta</li>
                                <li>Morfina sulfato 30 mg acción prolongada</li>
                                <li>Fenobarbital 100 mg</li>
                                <li>Oxicodona clorhidrato 5 mg acción corta</li>
                            </ul>
                        </div>
                        <div class="col-xs-6"><strong>Leyenda (ampollas)</strong><br>
                            <ul>
                                <li>Petidina clorhidrato 100 mg/2 mL</li>
                                <li>Morfina clorhidrato 10 mg/mL</li>
                                <li>Fentanilo citrato 0.005mg/mL x 10 mL</li>
                                <li>Fenobarbital sódico 100 mg/mL</li>
                            </ul>
                        </div>
                    </div-->
                </div>
            </div>
        </div>
        <div class="col-xs-5">
            <div class="panel panel-default">
                <div class="panel-body">

                    <div class="row d-flex align-items-center">
                        <div class="col-xs-4" >
                            @if ($logoHospital)
                            <img src="{{ $logoHospital }}" alt="Logo" height="40px" style="margin-top: -10px;">
                        @endif
                        </div>
                        <div class="col-xs-8 d-flex flex-column justify-content-center" style="font-size: 9px; text-align: right;">
                            <strong class="title " >{{ $headerPage->nombre_establecimiento }}</strong> <br>
                            <span >RUC: {{ $headerPage->ruc }}</span> <br>
                            <span class="single-line" style="white-space: nowrap;  font-size: 8px">{{ $headerPage->direccion }}</span> <br>
                        </div>
                    </div>

                    <div class="row mt-20">
                        <div class="col-xs-12 text-bold text-center">
                            {{ $title }}
                        </div>
                        <div class="col-xs-12 text-bold text-center" >
                            <span class="receta-codigo" >{{ $receta->RecetaEspecialCorrelativo }}</span>
                        </div>
                        <div class="col-xs-12 text-bold text-right">
                            <span>RUE: {{ $receta->idReceta }}</span>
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
                            <table class="table table-condensed table-bordered" style="margin-bottom: 5px;">
                                <thead>
                                    <tr style="background: #2B547D; color: white">
                                        <td class="th-center">Posología</td>
                                        <td class="th-center">Vía de Administración</td>
                                        <td class="th-center">Duración del Tratamiento</td>                                        
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($receta->Detalles->where('Item.TipoProducto', 0) as $key => $detalle)
                                        <tr class="text-center">
                                            <td>{{ $detalle->observaciones }}</td>
                                            <td>{{$detalle->Via->Descripcion }}</td>
                                            <td>{{ $detalle->DuracionTratamiento }}</td>
                                    @endforeach
                                </tbody>
                            </table>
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

                    <div class="row mt-12">
                        <div class="col-xs-6"><strong>Leyenda (tabletas)</strong><br>
                            <ul>
                                <li>Morfina sulfato 30 mg acción corta</li>
                                <li>Morfina sulfato 30 mg acción prolongada</li>
                                <li>Fenobarbital 100 mg</li>
                                <li>Oxicodona clorhidrato 5 mg acción corta</li>
                            </ul>
                        </div>
                        <div class="col-xs-6"><strong>Leyenda (ampollas)</strong><br>
                            <ul>
                                <li>Petidina clorhidrato 100 mg/2 mL</li>
                                <li>Morfina clorhidrato 10 mg/mL</li>
                                <li>Fentanilo citrato 0.005mg/mL x 10 mL</li>
                                <li>Fenobarbital sódico 100 mg/mL</li>
                            </ul>
                        </div>
                    </div>

                </div>       
            </div>
        </div>
    </div>

    <style>
        body {
            color: #2B547D;
            /* color de texto */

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

        .sign-line {
            border-top: 1px solid #2B547D;
        },

    </style>
@endsection
