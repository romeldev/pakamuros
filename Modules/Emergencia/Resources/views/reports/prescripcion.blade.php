<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Evolucion</title>

    {{-- importar hce.css --}}
    <link rel="stylesheet" href="{{ asset('css/oficio.css') }}">
    {{-- {!! cssInLine('css/oficio.css') !!} --}}
</head>
<body>
    @php
        $filiacion = $atencion->DatosAdicionales->SisFiliacion;
        $paciente = $atencion->paciente;
        $triaje = $atencion->triajeIngreso;

        $sv = $evolucion->SignoVital;

        $historia = $atencion->historiaEmergencia;

        $ef = $evolucion->ExamenFisico;

        $diagnosticos = $evolucion->EvolucionDiagnosticos;

        $examenes = $evolucion->RecetasDetallesServ;

        $medicamentos = $evolucion->RecetasDetallesFarm;

        $prescripciones = $evolucion->PrescripcionItems;

        $interconsultas = $evolucion->Interconsultas;

        $procedimientos = $evolucion->Procedimientos;

    @endphp

    {{-- TITULO --}}
    <div class="text-center">
        <h2>{{ $title }}</h2>
    </div>

    <br>
    {{-- SERVICIO Y PACIENTE --}}
    <table border="0" width="100%">
        <tr>
            <td width="50%">
                <table class="table table-condensed">
                    <tr>
                        <td class="text-bold" width="80px;">Cuenta</td>
                        <td>{{ $atencion->IdCuenta }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">Servicio:</td>
                        <td>{{ $evolucion->Servicio->Nombre }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">Fecha:</td>
                        <td>{{ $evolucion->Fecha->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">Cama:</td>
                        <td>{{ $evolucion->Estancia->Cama->Codigo?? '---' }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">Financ.</td>
                        <td>{{ $atencion->FuenteFinanciamiento->Descripcion }}</td>
                    </tr>
                </table>
            </td>
            <td width="50%">
                <table class="table table-condensed">
                    <tr>
                        <td class="text-bold" width="100px;">Paciente:</td>
                        <td>{{ $paciente->ApellidosNombres }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold" width="100px;">N° Historia:</td>
                        <td>
                            {{ $paciente->NumeroHistoria }}
                            <span style="padding-left: 20px">
                                <b>N° Archivo</b>
                                {{ $paciente->NumeroArchivo }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-bold">Sexo:</td>
                        <td>{{ $paciente->Sexo->Descripcion }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">Edad:</td>
                        <td>{{ $paciente->EdadText }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">Filiación:</td>
                        <td>{{ $filiacion->CodigoAsegurado }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <br>
    {{-- SIGNOS VITALES --}}
    <div>
        <div class="text-bold mb-1">SIGNOS VITALES</div>
        <table class="table table-border">
            <tr>
                <td class="text-center text-bold">PA</td>
                <td class="text-center text-bold">FC</td>
                <td class="text-center text-bold">FR</td>
                <td class="text-center text-bold">SAT02</td>
                <td class="text-center text-bold">TEMP</td>
                <td class="text-center text-bold">PESO</td>
                <td class="text-center text-bold">TALLA</td>
            </tr>
            <tr>
                <td class="text-center">{{ $sv->Presion? $sv->Presion.' mmHg': '' }}</td>
                <td class="text-center">{{ $sv->Fc? $sv->Fc.' r.p.m': '' }}</td>
                <td class="text-center">{{ $sv->Fr? $sv->Fr.' l.p.m': '' }}</td>
                <td class="text-center">{{ $sv->Sato2? $sv->Sato2.' %': '' }}</td>
                <td class="text-center">{{ $sv->Temp? $sv->Temp.' °C': '' }}</td>
                <td class="text-center">{{ $sv->Peso? $sv->Peso.' kg': '' }}</td>
                <td class="text-center">{{ $sv->Talla? $sv->Talla.' cm': '' }}</td>
            </tr>
        </table>
    </div>

    <br>
    {{-- TRATAMIENTO --}}
    <div>
        <div class="text-bold mb-1">TERAPÉUTICA - INTERCONSULTAS - EVOLUCION</div>
        {{-- Indicaciones --}}
        <div style="margin-left: 10px;">
            <!--div class="text-bold">Indicaciones:</div-->
            <ul class="list">
                @foreach ($prescripciones as $item)
                <li>{{ $item }}</li>
                @endforeach
            </ul>
        </div>

    </div>
</body>
</html>
