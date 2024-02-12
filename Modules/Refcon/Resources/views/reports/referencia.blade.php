<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Referencia</title>

    <style>
        .text-bold {
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .title {
            display: inline-block;
            font-size: 32px;
            font-weight: bold;
            border: 2px solid black;
            padding: 10px;
            font-weight: bold;
        }

        body {
            font-family: Arial;
            font-size: 14px !important;
        }


        .table {
            width: 100%;
            border-collapse: collapse; /* Colapsar bordes para evitar espacios entre celdas */
        }

        .table th, .table td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        td.nb {
            border: initial !important;
            padding: initial !important;
            text-align: initial !important;
        }

        .table-no-border th, .table-no-border td {
            border: initial;
            padding: initial;
            text-align: initial;
        }

        .bg-grey {
            background: #CCCCCC;
        }

        .bg-yellow {
            background: #FAFCE2;
        }

        .text-examenes {
            background: #BBDEFB !important;
            height: 200px;
        }
        .text-tratamiento {
            background: #BBDEFB !important;
            height: 130px;
        }
        .text-anamnesis {
            background: #BBDEFB !important;
            height: 130px;
        }
        .text-examen-fisico {
            background: #BBDEFB !important;
            height: 130px;
        }

    </style>
</head>
<body>

    @php
       
        $anamnesis = $atencion->AtencionCe->Anamnesis;
        $examenFisico = $atencion->AtencionCe->ExamenFisico;

    @endphp
    <table class="table">
        <tr>
            <td class="nb" width="6.8%"></td>
            <td class="nb" width="4.2%"></td>
            <td class="nb"></td>
            <td class="nb"></td>
            <td class="nb"></td>
            <td class="nb"></td>
            <td class="nb"></td>
            <td class="nb"></td>
            <td class="nb"></td>
            <td class="nb"></td>
            <td class="nb"></td>
            <td class="nb"></td>
            <td class="nb"></td>
            <td class="nb"></td>
            <td class="nb"></td>
            <td class="nb"></td>
            <td class="nb"></td>
        </tr>
        <tr>
            <td colspan="4" class="nb">
                <img src="{{ url('img/logo-minsa.png') }}" alt="" width="100%">
            </td>
            <td colspan="13" class="text-bold text-center nb">
                <div class="title" style="margin-left: 200px">
                    {{-- HOJA DE REFERENCIA INSTITUCIONAL --}}
                    SOLICITUD DE REFERENCIA INSTITUCIONAL
                </div>
            </td>
        </tr>
        <tr>
            <td colspan="18" class="bg-grey text-bold">1.- DATOS GENERALES</td>
        </tr>
        <tr>
            <td rowspan="2" class="bg-grey text-bold text-center">FECHA</td>
            <td class="text-center">Día</td>
            <td class="text-center">Mes</td>
            <td class="text-center">Año</td>
            <td rowspan="2" class="bg-grey text-bold text-center">Hora</td>
            <td rowspan="2" class="text-center">{{ $atencion->FechaHoraEgreso->format('H:i') }}</td>
            <td colspan="4" class="bg-yellow text-bold">ENTIDAD ASEGURADORA</td>
            <td colspan="3">
                @if ($atencion->DatosAdicionales->IdSiaSis)
                    S.I.S
                @endif
            </td>
            <td colspan="3" class="bg-yellow text-bold">NRO. HOJA REFERENCIA</td>
            <td>
                {{ $atencion->DatosAdicionales->NroReferenciaDestino }}
            </td>
        </tr>
        <tr>
            {{-- <td></td> --}}
            <td class="text-center">{{ $atencion->FechaHoraEgreso->format('d') }}</td>
            <td class="text-center">{{ $atencion->FechaHoraEgreso->format('m') }}</td>
            <td class="text-center">{{ $atencion->FechaHoraEgreso->format('Y') }}</td>
            {{-- <td></td> --}}
            {{-- <td></td> --}}
            <td colspan="4" class="bg-yellow text-bold">CODIGO DEL ASEGURADO</td>
            <td colspan="3">
                @if ($atencion->DatosAdicionales->IdSiaSis)
                    {{ $atencion->DatosAdicionales->SisFiliacion->NroAfiliacion }}
                @endif
            </td>
            <td colspan="3" class="bg-yellow text-bold">NRO. HISTORIA CLINICA</td>
            <td>{{ $atencion->Paciente->NumeroHistoria }}</td>
        </tr>
        <tr>
            <td colspan="2" class="bg-grey text-bold">COD. IPRESS</td>
            <td colspan="7" class="bg-grey text-bold">ESTABLECIMIENTO DE ORIGEN</td>
            <td colspan="2" class="bg-grey text-bold">COD. IPRESS</td>
            <td colspan="6" class="bg-grey text-bold">ESTABLECIMIENTO DE REFERENCIA</td>
        </tr>
        <tr>
            <td colspan="2">{{ $establecimientoOrigen->Codigo }}</td>
            <td colspan="7">{{ $establecimientoOrigen->Nombre }}</td>
            <td colspan="2">{{ $establecimientoDestino? $establecimientoDestino->Codigo: null }}</td>
            <td colspan="6">{{ $establecimientoDestino? $establecimientoDestino->Nombre: null }}</td>
        </tr>
        <tr>
            <td colspan="9" class="bg-grey text-bold">SERVICIO ORIGEN (UPS)</td>
            <td colspan="8" class="bg-grey text-bold">SERVICIO DESTINO (UPS)</td>
        </tr>
        <tr>
            <td colspan="9">{{ $atencion->TipoServicio->Descripcion }}</td>
            <td colspan="8">{{ $atencion->DestinoAtencion->Descripcion }}</td>
        </tr>

        {{-- 2.- IDENTIFICACIÓN DEL PACIENTE --}}
        <tr>
            <td colspan="17" class="bg-grey text-bold">2.- IDENTIFICACIÓN DEL PACIENTE</td>
        </tr>
        <tr>
            <td colspan="2" class="bg-yellow text-bold">DNI</td>
            <td colspan="5" class="bg-yellow text-bold">NOMBRES</td>
            <td colspan="6" class="bg-yellow text-bold">APELLIDO PATERNO</td>
            <td colspan="4" class="bg-yellow text-bold">APELLIDO MATERNO</td>
        </tr>
        <tr>
            <td colspan="2">{{ $atencion->Paciente->NroDocumento }}</td>
            <td colspan="5">{{ $atencion->Paciente->Nombres }}</td>
            <td colspan="6">{{ $atencion->Paciente->ApellidoPaterno }}</td>
            <td colspan="4">{{ $atencion->Paciente->ApellidoMaterno }}</td>
        </tr>
        <tr>
            <td colspan="3" class="bg-yellow text-bold">FECHA NACIMIENTO</td>
            <td colspan="3" class="text-center">{{ $atencion->Paciente->FechaNacimiento->format('d/m/Y') }}</td>
            <td colspan="2" class="bg-yellow text-bold">EDAD</td>
            <td colspan="6">{{ $atencion->EdadTextDetail }}</td>
            <td colspan="1" class="bg-yellow text-bold">SEXO</td>
            <td colspan="2">{{ $atencion->Paciente->Sexo->Descripcion }}</td>
        </tr>
        <tr>
            <td colspan="10" class="bg-yellow text-bold">DIRECCION</td>
            <td colspan="3" class="bg-yellow text-bold">DEPARTAMENTO</td>
            <td colspan="2" class="bg-yellow text-bold">PROVINCIA</td>
            <td colspan="2" class="bg-yellow text-bold">DISTRITO</td>
        </tr>
        <tr>
            <td colspan="10">
                {{ $atencion->Paciente->DireccionDomicilio }}
            </td>
            <td colspan="3">
                {{ $atencion->Paciente->DistritoDomicilio->Provincia->Departamento->Nombre }}
            </td>
            <td colspan="2">
                {{ $atencion->Paciente->DistritoDomicilio->Provincia->Nombre }}
            </td>
            <td colspan="2">
                {{ $atencion->Paciente->DistritoDomicilio->Nombre }}
            </td>
        </tr>
        <tr>
            <td colspan="17" class="bg-grey text-bold">3.- RESUMEN DE HISTORIA CLÍNICA</td>
        </tr>
        <tr>
            <td colspan="2" class="bg-yellow text-bold text-center">ANAMNESIS</td>
            <td colspan="15">
                <div class="text-anamnesis">
                    {!! $anamnesis !!}
                </div>
            </td>
        </tr>
        <tr>
            <td colspan="2" rowspan="2" class="bg-yellow text-bold text-center">EXÁMEN FÍSICO</td>
            <td colspan="2" class="bg-yellow text-bold text-center">(T°)</td>
            <td colspan="2">37.00</td>
            <td colspan="2" class="bg-yellow text-bold text-center">(PA)</td>
            <td colspan="2">120/80</td>
            <td colspan="2" class="bg-yellow text-bold text-center">(FR)</td>
            <td colspan="2">18</td>
            <td colspan="2" class="bg-yellow text-bold text-center">(FC)</td>
            <td colspan="1">80</td>
        </tr>
        <tr>
            {{-- <td colspan="2"></td> --}}
            <td colspan="15">
                <div class="text-examen-fisico">
                    {!! $examenFisico !!}
                </div>
            </td>
        </tr>
        <tr>
            <td colspan="2" rowspan="2" class="bg-yellow text-bold text-center">EXÁMENES AUXILIARES</td>
            <td colspan="5" class="bg-grey text-bold text-center">PROCEDIMIENTOS</td>
            <td colspan="6" class="bg-grey text-bold text-center">PRUEBAS DE LABORATORIO</td>
            <td colspan="4" class="bg-grey text-bold text-center">DIAGNÓSTICO POR IMAGENES</td>
        </tr>
        <tr>
            {{-- <td colspan="2"></td> --}}
            <td colspan="5">
                <div class="text-examenes"></div>
            </td>
            <td colspan="6">
                <div class="text-examenes"></div>
            </td>
            <td colspan="4">
                <div class="text-examenes"></div>
            </td>
        </tr>
        <tr>
            <td colspan="2" class="bg-yellow text-bold text-center">DIAGNÓSTICO</td>
            <td colspan="15">

                <table width="100%" border="0" class="table-no-border">
                    {{-- <tr>
                        <td width="80">INDEX</td>
                        <td width="80">CODIGO</td>
                        <td>DESCRIPCION</td>
                        <td width="140">TIPO</td>
                    </tr> --}}
                    @foreach ($atencion->AtencionDiagnosticos as $key => $dx)
                        <tr>
                            <td width="80" class="text-bold">DX {{$key+1 }}</td>
                            <td width="80">{{ $dx->Diagnostico->Codigo }}</td>
                            <td >{{ $dx->Diagnostico->Descripcion }}</td>
                            <td width="140">Tipo: {{ $dx->SubClasificacionDx->Descripcion }}</td>
                        </tr>
                    @endforeach
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="2" class="bg-yellow text-bold text-center">TRATAMIENTO</td>
            <td colspan="15">
                <div class="text-tratamiento"></div>
            </td>
        </tr>

        {{-- 4.- DATOS DE LA REFERENCIA --}}
        <tr>
            <td colspan="17" class="bg-grey text-bold">4.- DATOS DE LA REFERENCIA</td>
        </tr>
        <tr>
            <td colspan="3" class="bg-grey text-bold">MOTIVO DE REFERENCIA</td>
            <td colspan="8">
                {{-- 1.- NO CAPACIDAD RESOLUTIVA (POR EL NIVEL DEL EESS) --}}
            </td>
            <td colspan="6" class="bg-grey text-bold">NOTA/OBSERVACIONES</td>
        </tr>
        <tr>
            <td colspan="3" class="bg-grey text-bold">DETALLE DEL MOTIVO</td>
            <td colspan="8">
                {{-- I/C ESPECIALISTA --}}
            </td>
            <td colspan="6"></td>
        </tr>
        <tr>
            <td colspan="3" class="bg-grey text-bold">ESPECIALIDAD DEL DESTINO</td>
            <td colspan="14">
                {{-- CIRUGIA GENERAL --}}
            </td>
        </tr>
        <tr>
            <td colspan="1" class="bg-grey text-bold text-center">CONDICIÓN PACIENTE</td>
            <td colspan="2">
                <label style="display: inline-block">
                    <input type="checkbox"> ESTABLE
                </label>
                <br>
                <label style="display: inline-block">
                    <input type="checkbox"> MAL ESTADO
                </label>
                <br>
                <label style="display: inline-block">
                    <input type="checkbox"> GRAVE
                </label>
            </td>
            <td colspan="2" class="bg-grey text-bold text-center">TIPO DE TRANSPORTE</td>
            <td colspan="2">
                <label style="display: inline-block">
                    <input type="checkbox"> TERRESTRE
                </label>
                <br>
                <label style="display: inline-block">
                    <input type="checkbox"> AÉREO
                </label>
                <br>
                <label style="display: inline-block">
                    <input type="checkbox"> FLUVIAL
                </label>
                <br>
                <label style="display: inline-block">
                    <input type="checkbox"> MARITIMO
                </label>
                <br>
                <label style="display: inline-block">
                    <input type="checkbox"> GRAVE
                </label>
            </td>
            <td colspan="3" class="bg-grey text-bold text-center">COORDINACIÓN DE LA REFERENCIA</td>

            <td colspan="7">
                - FECHA EN QUE SERÁ ATENDIDO <br>
                - HORA EN QUE SERÁ ATENDIDO <br>
                - NOMBRE DE QUIÉN LO ATENDERÁ <br>
                - NOMBRE CON QUIÉN COORDINÓ LA ATENCIÓN (ACEPTAR) <br>
                - NOMBRE QUIÉN COORDINÓ LA REFERENCIA
            </td>
        </tr>

        <tr>
            <td colspan="4" class="bg-grey text-bold text-center">RESPONSABLE DE LA REF.</td>
            <td colspan="5" class="bg-grey text-bold text-center">RESPONSABLE DEL EESS</td>
            <td colspan="5" class="bg-grey text-bold text-center">PERSONAL QUE ACOMPAÑA</td>
            <td colspan="3" class="bg-grey text-bold text-center">PERSONAL QUE RECIBE</td>
        </tr>
        <tr>
            <td colspan="4">{{ $atencion->MedicoIngreso->Empleado->ApellidosNombres }}</td>
            <td colspan="5">{{ $atencion->MedicoIngreso->Empleado->ApellidosNombres }}</td>
            <td colspan="5"></td>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td colspan="4" class="bg-yellow text-bold text-center">PROFESIÓN</td>
            <td colspan="5" class="bg-yellow text-bold text-center">PROFESIÓN</td>
            <td colspan="5" class="bg-yellow text-bold text-center">PROFESIÓN</td>
            <td colspan="3" class="bg-yellow text-bold text-center">PROFESIÓN</td>
        </tr>
        <tr>
            <td colspan="4"></td>
            <td colspan="5"></td>
            <td colspan="5"></td>
            <td colspan="3">.</td>
        </tr>
        <tr>
            <td colspan="4" class="bg-yellow text-bold text-center">COLEGIO PROF.</td>
            <td colspan="5" class="bg-yellow text-bold text-center">COLEGIO PROF.</td>
            <td colspan="5" class="bg-yellow text-bold text-center">COLEGIO PROF.</td>
            <td colspan="3" class="bg-yellow text-bold text-center">COLEGIO PROF.</td>
        </tr>
        <tr>
            <td colspan="4">{{ $atencion->MedicoIngreso->Colegiatura }}</td>
            <td colspan="5">{{ $atencion->MedicoIngreso->Colegiatura }}</td>
            <td colspan="5"></td>
            <td colspan="3">.</td>
        </tr>
        <tr>
            <td colspan="4">FIRMA Y SELLO</td>
            <td colspan="5">FIRMA Y SELLO</td>
            <td colspan="5">FIRMA Y SELLO</td>
            <td colspan="3">FIRMA Y SELLO</td>
        </tr>
        <tr>
            <td colspan="13" class="bg-grey text-bold">CONDICIÓN DEL USUARIO A LA LLEGADA AL ESTABLECIMIENTO DE SALUD DE DESTINO DE LA REFERENCIA</td>
            <td colspan="4">
                <label style="display: inline-block">
                    <input type="checkbox"> ESTABLE
                </label>
                <label style="display: inline-block">
                    <input type="checkbox"> MAL ESTADO
                </label>
                <label style="display: inline-block">
                    <input type="checkbox"> GRAVE
                </label>
            </td>
        </tr>
    </table>
</body>
</html>