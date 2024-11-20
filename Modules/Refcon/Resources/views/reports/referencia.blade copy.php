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
            /* font-size: 14px !important; */
            font-size: 10px !important;
        }


        .table {
            width: 100%;
            border-collapse: collapse; /* Colapsar bordes para evitar espacios entre celdas */
        }

        .table th, .table td {
            border: 1px solid black;
            /* padding: 8px; */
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
            height: 130px;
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
                <!-- <img src="{{ url('img/logo-minsa.png') }}" alt="" width="100%"> -->
                <img src="{{ imgInLine('img/logo-minsa.png') }}" alt="" width="100%">
            </td>
            <td colspan="13" class="text-bold text-center nb">
                <div class="title" style="margin-left: 200px">
                    HOJA DE REFERENCIA INSTITUCIONAL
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
            <td rowspan="2" class="text-center">{{ $referencia->FechaHora->format('H:i') }}</td>
            <td colspan="4" class="bg-yellow text-bold">ENTIDAD ASEGURADORA</td>

            <td colspan="3">
                {{ $referencia->Paciente->Financiador->Descripcion }}
            </td>
            <td colspan="3" class="bg-yellow text-bold">NRO. HOJA REFERENCIA</td>
            <td>
                {{ $referencia->Numero }}
            </td>
        </tr>
        <tr>
            {{-- <td></td> --}}
            <td class="text-center">{{ $referencia->FechaHora->format('d') }}</td>
            <td class="text-center">{{ $referencia->FechaHora->format('m') }}</td>
            <td class="text-center">{{ $referencia->FechaHora->format('Y') }}</td>
            {{-- <td></td> --}}
            {{-- <td></td> --}}
            <td colspan="4" class="bg-yellow text-bold">CODIGO DEL ASEGURADO</td>
            <td colspan="3">
                {{ $referencia->Paciente->NroSeguro }}
            </td>
            <td colspan="3" class="bg-yellow text-bold">NRO. HISTORIA CLINICA</td>
            <td>{{ $referencia->Paciente->NroHistoria }}</td>
        </tr>
        <tr>
            <td colspan="2" class="bg-grey text-bold">COD. IPRESS</td>
            <td colspan="7" class="bg-grey text-bold">ESTABLECIMIENTO DE ORIGEN</td>
            <td colspan="2" class="bg-grey text-bold">COD. IPRESS</td>
            <td colspan="6" class="bg-grey text-bold">ESTABLECIMIENTO DE REFERENCIA</td>
        </tr>
        <tr>
            <td colspan="2">{{ $referencia->EstabOrigen->Codigo }}</td>
            <td colspan="7">{{ $referencia->EstabOrigen->Nombre }}</td>
            <td colspan="2">{{ $referencia->EstabOrigen->Codigo }}</td>
            <td colspan="6">{{ $referencia->EstabOrigen->Nombre }}</td>
        </tr>
        <tr>
            <td colspan="9" class="bg-grey text-bold">SERVICIO ORIGEN (UPS)</td>
            <td colspan="8" class="bg-grey text-bold">SERVICIO DESTINO (UPS)</td>
        </tr>
        <tr>
            <td colspan="9">{{ $referencia->DescServicioOrigen }}</td>
            <td colspan="8">{{ $referencia->DescServicioDestino }}</td>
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
            <td colspan="2">{{ $referencia->Paciente->NroDocumento }}</td>
            <td colspan="5">{{ $referencia->Paciente->Nombres }}</td>
            <td colspan="6">{{ $referencia->Paciente->ApellidoPaterno }}</td>
            <td colspan="4">{{ $referencia->Paciente->ApellidoMaterno }}</td>
        </tr>

        <tr>
            <td colspan="3" class="bg-yellow text-bold">FECHA NACIMIENTO</td>
            <td colspan="3" class="text-center">{{ $referencia->Paciente->FechaNacimiento->format('d/m/Y') }}</td>
            <td colspan="2" class="bg-yellow text-bold">EDAD</td>
            <td colspan="6">{{ $referencia->Paciente->EdadTextDetail }}</td>
            <td colspan="1" class="bg-yellow text-bold">SEXO</td>
            <td colspan="2">{{ $referencia->Paciente->TipoSexo->Descripcion }}</td>
        </tr>
        <tr>
            <td colspan="10" class="bg-yellow text-bold">DIRECCION</td>
            <td colspan="3" class="bg-yellow text-bold">DEPARTAMENTO</td>
            <td colspan="2" class="bg-yellow text-bold">PROVINCIA</td>
            <td colspan="2" class="bg-yellow text-bold">DISTRITO</td>
        </tr>

        <tr>
            <td colspan="10">
                {{ $referencia->Paciente->Direccion }}
            </td>
            <td colspan="3">
                {{ $referencia->Paciente->DistritoActual->Provincia->Departamento->Nombre }}
            </td>
            <td colspan="2">
                {{ $referencia->Paciente->DistritoActual->Provincia->Nombre }}
            </td>
            <td colspan="2">
                {{ $referencia->Paciente->DistritoActual->Nombre }}
            </td>
        </tr>
        <tr>
            <td colspan="17" class="bg-grey text-bold">3.- RESUMEN DE HISTORIA CLÍNICA</td>
        </tr>
        <tr>
            <td colspan="2" class="bg-yellow text-bold text-center">ANAMNESIS</td>
            <td colspan="15">
                <div class="text-anamnesis">
                    {!! $referencia->Cita->ResumenAnamnesis !!}
                </div>
            </td>
        </tr>
        <tr>
            <td colspan="2" rowspan="2" class="bg-yellow text-bold text-center">EXÁMEN FÍSICO</td>
            <td colspan="2" class="bg-yellow text-bold text-center">(T°)</td>
            <td colspan="2">{{ $referencia->Cita->Temperatura }}</td>
            <td colspan="2" class="bg-yellow text-bold text-center">(PA)</td>
            <td colspan="2">{{ $referencia->Cita->Presion }}</td>
            <td colspan="2" class="bg-yellow text-bold text-center">(FR)</td>
            <td colspan="2">{{ $referencia->Cita->FrecuenciaCardiaca }}</td>
            <td colspan="2" class="bg-yellow text-bold text-center">(FC)</td>
            <td colspan="1">{{ $referencia->Cita->FrecuenciaRespiratoria }}</td>
        </tr>
        <tr>
            {{-- <td colspan="2"></td> --}}
            <td colspan="15">
                <div class="text-examen-fisico">
                    {!! $referencia->Cita->ResumenExamenFisico !!}
                </div>
            </td>
        </tr>

        @php
            $procedimientosAll = $referencia->ReferenciaProcedimientos()->with('Servicio')->get();
            $procedimientos = $referencia->ReferenciaProcedimientos->where('Grupo', 'P');
            $laboratorios = $referencia->ReferenciaProcedimientos->where('Grupo', 'L');
            $imagenes = $referencia->ReferenciaProcedimientos->where('Grupo', 'I');

            $tratamientos = $referencia->ReferenciaTratamientos()->with('Medicamento')->get();

        @endphp
        <tr>
            <td colspan="2" rowspan="2" class="bg-yellow text-bold text-center">EXÁMENES AUXILIARES</td>
            <td colspan="5" class="bg-grey text-bold text-center">PROCEDIMIENTOS</td>
            <td colspan="6" class="bg-grey text-bold text-center">PRUEBAS DE LABORATORIO</td>
            <td colspan="4" class="bg-grey text-bold text-center">DIAGNÓSTICO POR IMAGENES</td>
        </tr>
        <tr>
            {{-- <td colspan="2"></td> --}}
            <td colspan="5" style="position: relative;">
                <div class="text-examenes">

                    @if ($procedimientos->count())
                        <ul style="margin: 0; padding: 0; list-style-type: none;">
                            @foreach ($procedimientos as $procedimiento)
                                <li>{{ $procedimiento->Servicio->Codigo.' - '.$procedimiento->Servicio->Nombre }}</li>
                            @endforeach
                        </ul>
                    @else
                        <svg width="100%" height="100%" viewBox="0 0 100% 0" xmlns="http://www.w3.org/2000/svg">
                            <line x1="0" y1="0" x2="100%" y2="100%" stroke="black" stroke-width="1"/>
                        </svg>
                    @endif
                </div>
            </td>
            <td colspan="6">
                <div class="text-examenes">
                    @if ($laboratorios->count())
                        <ul style="margin: 0; padding: 0; list-style-type: none;">
                            @foreach ($laboratorios as $procedimiento)
                                <li>{{ $procedimiento->Servicio->Codigo.' - '.$procedimiento->Servicio->Nombre }}</li>
                            @endforeach
                        </ul>
                    @else
                        <svg width="100%" height="100%" viewBox="0 0 100% 0" xmlns="http://www.w3.org/2000/svg">
                            <line x1="0" y1="0" x2="100%" y2="100%" stroke="black" stroke-width="1"/>
                        </svg>
                    @endif
                </div>
            </td>
            <td colspan="4">
                <div class="text-examenes">
                    @if ($imagenes->count())
                        <ul style="margin: 0; padding: 0; list-style-type: none;">
                            @foreach ($imagenes as $procedimiento)
                                <li>{{ $procedimiento->Servicio->Codigo.' - '.$procedimiento->Servicio->Nombre }}</li>
                            @endforeach
                        </ul>
                    @else
                        <svg width="100%" height="100%" viewBox="0 0 100% 0" xmlns="http://www.w3.org/2000/svg">
                            <line x1="0" y1="0" x2="100%" y2="100%" stroke="black" stroke-width="1"/>
                        </svg>
                    @endif
                </div>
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
                    @foreach ($referencia->ReferenciaDiagnosticos as $key => $dx)
                        <tr>
                            <td width="80" class="text-bold">DX {{ $dx->NumeroDx }}</td>
                            <td width="80">{{ $dx->Diagnostico->Codigo }}</td>
                            <td >{{ $dx->Diagnostico->Descripcion }}</td>
                            <td width="140">Tipo: {{ $dx->TipoDx->Descripcion }}</td>
                        </tr>
                    @endforeach
                </table>
            </td>
        </tr>

        <tr>
            <td colspan="2" class="bg-yellow text-bold text-center">TRATAMIENTO</td>
            <td colspan="15">
                <div class="text-tratamiento">
                    @if ($tratamientos->count())
                        <ul style="margin: 0; padding: 0; list-style-type: none;">
                            @foreach ($tratamientos as $tratamiento)
                                <li>{{ $tratamiento->Codigo.' - '.$tratamiento->Medicamento->Nombre }}</li>
                            @endforeach
                        </ul>
                    @else
                        <svg width="100%" height="100%" viewBox="0 0 100% 0" xmlns="http://www.w3.org/2000/svg">
                            <line x1="0" y1="0" x2="100%" y2="100%" stroke="black" stroke-width="1"/>
                        </svg>
                    @endif
                </div>
            </td>
        </tr>

        {{-- 4.- DATOS DE LA REFERENCIA --}}
        <tr>
            <td colspan="17" class="bg-grey text-bold">4.- DATOS DE LA REFERENCIA</td>
        </tr>
        <tr>
            <td colspan="3" class="bg-grey text-bold">MOTIVO DE REFERENCIA</td>
            <td colspan="8">
                {{ $referencia->MotivoReferencia->IdMotivoReferencia.'.- '.$referencia->MotivoReferencia->Descripcion }}
            </td>
            <td colspan="6" class="bg-grey text-bold">NOTA/OBSERVACIONES</td>
        </tr>
        <tr>
            <td colspan="3" class="bg-grey text-bold">DETALLE DEL MOTIVO</td>
            <td colspan="8">
                {{ $referencia->MotivoReferencia->IdMotivoReferencia.'.- '.$referencia->MotivoReferencia->Descripcion }}
            </td>
            <td colspan="6">
                {{ $referencia->Notas }}
            </td>
        </tr>

        <tr>
            <td colspan="3" class="bg-grey text-bold">ESPECIALIDAD DEL DESTINO</td>
            <td colspan="14">
                {{ $referencia->Especialidad->Descripcion }}
            </td>
        </tr>
        <tr>
            <td colspan="1" class="bg-grey text-bold text-center">CONDICIÓN PACIENTE</td>
            <td colspan="2">
                <label style="display: inline-block">
                    <input type="checkbox" {{$referencia->CondicionPaciente->Codigo=='E'? 'checked': ''}}> ESTABLE
                </label>
                <br>
                <label style="display: inline-block">
                    <input type="checkbox" {{$referencia->CondicionPaciente->Codigo=='M'? 'checked': ''}}> MAL ESTADO
                </label>
                <br>
                <label style="display: inline-block">
                    <input type="checkbox" {{$referencia->CondicionPaciente->Codigo=='G'? 'checked': ''}}> GRAVE
                </label>
            </td>

            @php
                $tiposTransporte = $referencia->TiposTransporte->pluck('Codigo')->values()->toArray();
            @endphp
            <td colspan="2" class="bg-grey text-bold text-center">TIPO DE TRANSPORTE</td>
            <td colspan="2">
                <label style="display: inline-block">
                    <input type="checkbox" {{ in_array('T', $tiposTransporte)? 'checked': '' }}> TERRESTRE
                </label>
                <br>
                <label style="display: inline-block">
                    <input type="checkbox" {{ in_array('A', $tiposTransporte)? 'checked': '' }}> AÉREO
                </label>
                <br>
                <label style="display: inline-block">
                    <input type="checkbox" {{ in_array('F', $tiposTransporte)? 'checked': '' }}> FLUVIAL
                </label>
                <br>
                <label style="display: inline-block">
                    <input type="checkbox" {{ in_array('M', $tiposTransporte)? 'checked': '' }}> MARITIMO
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
            <td colspan="4">{{ $referencia->ResponsableReferencia->ApellidosNombres }}</td>
            <td colspan="5">{{ $referencia->ResponsableEstab->ApellidosNombres }}</td>
            <td colspan="5">{{ $referencia->ResponsableAcompania->ApellidosNombres }}</td>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td colspan="4" class="bg-yellow text-bold text-center">PROFESIÓN</td>
            <td colspan="5" class="bg-yellow text-bold text-center">PROFESIÓN</td>
            <td colspan="5" class="bg-yellow text-bold text-center">PROFESIÓN</td>
            <td colspan="3" class="bg-yellow text-bold text-center">PROFESIÓN</td>
        </tr>
        <tr>
            <td colspan="4">{{ $referencia->ResponsableReferencia->Profesion->Descripcion }}</td>
            <td colspan="5">{{ $referencia->ResponsableEstab->Profesion->Descripcion }}</td>
            <td colspan="5">{{ $referencia->ResponsableAcompania->Profesion->Descripcion }}</td>
            <td colspan="3">.</td>
        </tr>
        <tr>
            <td colspan="4" class="bg-yellow text-bold text-center">COLEGIO PROF.</td>
            <td colspan="5" class="bg-yellow text-bold text-center">COLEGIO PROF.</td>
            <td colspan="5" class="bg-yellow text-bold text-center">COLEGIO PROF.</td>
            <td colspan="3" class="bg-yellow text-bold text-center">COLEGIO PROF.</td>
        </tr>
        <tr>
            <td colspan="4">{{ $referencia->ResponsableReferencia->Colegio->Descripcion }}</td>
            <td colspan="5">{{ $referencia->ResponsableEstab->Colegio->Descripcion }}</td>
            <td colspan="5">{{ $referencia->ResponsableAcompania->Colegio->Descripcion }}</td>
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
