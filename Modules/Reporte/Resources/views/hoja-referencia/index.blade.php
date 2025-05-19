<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>CONTRAREFERENCIA</title>

    {{-- <link rel="stylesheet" href="{{ asset('build/css/refcon.css') }}"> --}}
    {!! cssInLine('build/css/refcon.css') !!}
    <style>
        .td-borde {
          border-right: 1px solid black;
        }

        .border-none {
          border: none
        }
      
        .tabla-simple {
          width: 100%;
          border-collapse: collapse;
          margin: 0;
          padding: 0;
          
        }
      </style>
</head>

<body>
    @php

        $paciente = $referencia->SolicitudPaciente;
        $cita = $referencia->SolicitudCita;
        $responsableSolicitud = $referencia->ResponsableSolicitud;
        $responsableRegistro = $referencia->ResponsableRegistro;
        $responsableEstablecimiento = $referencia->ResponsableEstablecimiento;
        $responsableAcompania = $referencia->ResponsableAcompania;

        //$diagnosticosOrigen = $referencia->SolicitudDiagnosticos->where('Tipo', 'O');
        //$diagnosticosIngreso = $referencia->SolicitudDiagnosticos->where('Tipo', 'I');
        $diagnosticosEgreso = $referencia->SolicitudDiagnosticos->where('Tipo', 'E');

        $procedimientos = $referencia->SolicitudProcedimientos->where('Grupo','P');
        $laboratorio = $referencia->SolicitudProcedimientos->where('Grupo','L');
        $imagenes = $referencia->SolicitudProcedimientos->where('Grupo','I');

        $tratamientos = $referencia->SolicitudTratamientos;

        $transportes = $referencia->SolicitudTransportes->pluck('CodigoTransporte')->toArray();
        $codigoCondicion = $referencia->CodigoCondicion;

    @endphp
    <table class="table table-border">
        <tr>
            <td width="7.6%" style="border: 0; padding: 0;">
                {{-- 1 --}}
            </td>
            <td width="6.6%" style="border: 0; padding: 0;">
                {{-- 2 --}}
            </td>
            <td width="6.6%" style="border: 0; padding: 0;">
                {{-- 3 --}}
            </td>
            <td width="6.6%" style="border: 0; padding: 0;">
                {{-- 4 --}}
            </td>
            <td width="6.6%" style="border: 0; padding: 0;">
                {{-- 5 --}}
            </td>
            <td width="6.6%" style="border: 0; padding: 0;">
                {{-- 6 --}}
            </td>
            <td width="6.6%" style="border: 0; padding: 0;">
                {{-- 7 --}}
            </td>
            <td width="5.6%" style="border: 0; padding: 0;">
                {{-- 8 --}}
            </td>
            <td width="6.6%" style="border: 0; padding: 0;">
                {{-- 9 --}}
            </td>
            <td width="6.6%" style="border: 0; padding: 0;">
                {{-- 10 --}}
            </td>
            <td width="6.6%" style="border: 0; padding: 0;">
                {{-- 11 --}}
            </td>
            <td width="6.6%" style="border: 0; padding: 0;">
                {{-- 12 --}}
            </td>
            <td width="6.6%" style="border: 0; padding: 0;">
                {{-- 13 --}}
            </td>
            <td width="6.6%" style="border: 0; padding: 0;">
                {{-- 14 --}}
            </td>
            <td width="6.6%" style="border: 0; padding: 0;">
                {{-- 15 --}}
            </td>
            <td width="6.6%" style="border: 0; padding: 0;">
                {{-- 16 --}}
            </td>
        </tr>
        {{-- 1. DATOS GENERALES --}}
        <tr>
            <td colspan="16" class="bg-gray text-bold">
                1. DATOS GENERALES
            </td>
        </tr>
        {{-- FECHA --}}
        <tr>
            <td rowspan="2" class="bg-gray text-bold text-center">FECHA</td>
            <td class="text-center">Día</td>
            <td class="text-center">Mes</td>
            <td class="text-center">Año</td>
            <td rowspan="2" class="bg-gray text-bold text-center">Hora</td>
            <td rowspan="2" class="text-center">{{ $referencia->FechaRegistro->format('h:i:s') }}</td>

            <td colspan="3" class="text-center text-bold">ENTIDAD ASEGURADORA</td>
            <td colspan="2" class="text-center">{{ $cita->Financiador->Descripcion }}</td>

            <td colspan="3" class="text-center text-bold">NRO. HOJA REFERENCIA</td>
            <td colspan="2" class="text-center text-bold">{{ $referencia->Numero }}</td>
        </tr>
        <tr>
            <td class="text-center">{{ $referencia->FechaRegistro->format('Y') }}</td>
            <td class="text-center">{{ $referencia->FechaRegistro->format('m') }}</td>
            <td class="text-center">{{ $referencia->FechaRegistro->format('d') }}</td>

            <td colspan="3" class="text-center text-bold">CODIGO DEL ASEGURADO</td>
            <td colspan="2" class="text-center">{{ $cita->NroSeguro }}</td>

            <td colspan="3" class="text-center text-bold">NRO. HISTORIA CLÍNICA</td>
            <td colspan="2" class="text-center">{{ $paciente->NroHistoria }}</td>
        </tr>
        {{-- Código IPRESS --}}
        <tr>
            <td colspan="2" class="bg-gray text-bold">Código IPRESS</td>
            <td colspan="6" class="bg-gray text-bold">ESTABLECIMIENTO DE ORIGEN</td>
            <td colspan="2" class="bg-gray text-bold">Código IPRESS</td>
            <td colspan="6" class="bg-gray text-bold">ESTABLECIMIENTO DE REFERENCIA</td>
        </tr>
        <tr>
            <td colspan="2" class="text-center">{{ $referencia->IpressOrigen->CodigoSusalud }}</td>
            <td colspan="6">{{ $referencia->IpressOrigen->Nombre }}</td>
            <td colspan="2" class="text-center">{{ $referencia->IpressDestino->CodigoSusalud }}</td>
            <td colspan="6">{{ $referencia->IpressDestino->Nombre }}</td>
        </tr>
        {{-- SERVICIO ORIGEN... --}}
        <tr>
            <td colspan="8" class="bg-gray text-bold">SERVICIO ORIGEN DE LA REFERENCIA (UPS)</td>
            <td colspan="8" class="bg-gray text-bold">SERVICIO DESTINO DE LA REFERENCIA (UPS)</td>
        <tr></tr>
        <tr>
            <td colspan="8">{{ $referencia->UpssOrigen->Descripcion }}</td>
            <td colspan="8">{{ $referencia->UpssDestino->Descripcion }}</td>
        <tr></tr>
        {{-- 2. IDENTIFICACIÓN DEL PACIENTE --}}
        <tr>
            <td colspan="16" class="bg-gray text-bold">2. IDENTIFICACIÓN DEL PACIENTE</td>
        </tr>
        {{-- APELLIDO... --}}
        <tr>
            <td rowspan="2" colspan="2" class="bg-yellow">
                {{ $paciente->Documento->Descripcion }}
                {{ $paciente->NroDocumento }}
            </td>
            <td colspan="5" class="bg-yellow text-bold">NOMBRE(S)</td>
            <td colspan="5" class="bg-yellow text-bold">APELLIDO PATERNO</td>
            <td colspan="4" class="bg-yellow text-bold">APELLIDO MATERNO</td>
        </tr>
        <tr>
            <!--td rowspan="2" colspan="2">
                {{ $paciente->Documento->Descripcion }}
                {{ $paciente->NroDocumento }}
            </td-->
            <td colspan="5">{{ $paciente->Nombres }}</td>
            <td colspan="5">{{ $paciente->ApellidoPaterno }}</td>
            <td colspan="4">{{ $paciente->ApellidoMaterno }}</td>
        </tr>
        <tr>
            <td colspan="3" class="bg-yellow text-bold">FECHA NACIMIENTO</td>
            <td colspan="2">{{ $paciente->FechaNacimiento->format('d/m/Y') }}</td>

            <td colspan="2" class="bg-yellow text-bold">EDAD</td>
            <td colspan="5">{{ $paciente->EdadTextDetail }}</td>

            <td class="bg-yellow text-bold">SEXO</td>
            <td>{{ $paciente->Sexo->Descripcion }}</td>

            <td class="bg-yellow text-bold">CELULAR</td>
            <td >785412548</td>
        </tr>

        {{-- DOMICILIO... --}}
        <tr>
            <td colspan="7" class="bg-yellow text-bold">DIRECCIÓN</td>
            <td colspan="3" class="bg-yellow text-bold">DEPARTAMENTO</td>
            <td colspan="3" class="bg-yellow text-bold">PROVINCIA</td>
            <td colspan="3" class="bg-yellow text-bold">DISTRITO</td>
        </tr>
        <tr>
            <td colspan="7" >{{ $paciente->Direccion }}</td>
            <td colspan="3">{{ $paciente->DistritoActual->Provincia->Departamento->Nombre }}</td>
            <td colspan="3">{{ $paciente->DistritoActual->Provincia->Nombre }}</td>
            <td colspan="3">{{ $paciente->DistritoActual->Nombre }}</td>
        </tr>

        {{-- 3. RESUMEN DE HISTORIA CLÍNICA --}}
        <tr>
            <td colspan="16" class="bg-gray text-bold">3. RESUMEN DE HISTORIA CLÍNICA</td>
        </tr>
        <tr>
            <td colspan="2" class="text-center text-bold bg-yellow">ANAMNESIS</td>
            <td colspan="14" style="height: 60px; vertical-align: top;">
                @if ($cita->ResumenAnamnesis)
                    {{ $cita->ResumenAnamnesis}}
                @else
                    <img src="{{ imgInline('build/img/refcon-no-content2.png') }}" height="100%" width="100%" alt="no-dx">
                @endif
            </td>
        </tr>
        <tr>
            <td colspan="2" class="text-center text-bold bg-yellow">EXÁMEN FÍSICO</td>
            <td colspan="14" class="td-border" style="height: 60px; vertical-align: top; padding:0;">
                <table class="tabla-simple">
                    <tr>
                        <td style="border: none; border-bottom: 1px solid; border-right: 1px solid" class="bg-yellow text-bold text-center">(T°)</td>
                        <td style="border: none; border-right: 1px solid">{{ $cita->Temperatura }}</td>
                        <td style="border: none; border-right: 1px solid" class="bg-yellow text-bold text-center">(PA)</td>
                        <td style="border: none; border-right: 1px solid">{{ $cita->Presion }}</td>
                        <td style="border: none; border-right: 1px solid" class="bg-yellow text-bold text-center">(FR)</td>
                        <td style="border: none; border-right: 1px solid">{{ $cita->FrecuenciaCardiaca }}</td>
                        <td style="border: none; border-right: 1px solid" class="bg-yellow text-bold text-center">(FC)</td>
                        <td style="border: none">{{ $cita->FrecuenciaRespiratoria }}</td>
                    </tr>
                    <tr>
                        <td colspan="9" style="border: none">
                            {{ $cita->ResumenExamenFisico }}
                        </td>
                    </tr>
                </table>
                
            </td>
        </tr>
        <tr>
            <td colspan="2" class="text-center text-bold bg-yellow">EXÁMENES <br> AUXILIARES</td>
            <td colspan="14" style="height: 60px; vertical-align: top; padding:0">
                <table class="tabla-simple">
                    <tr class="text-bold bg-gray" style="padding: 0; margin:0">
                        <td style="width: 33.33%; border:none; border-right: 1px solid;">PROCEDIMIENTOS</td>
                        <td style="width: 33.33%; border:none; border-right: 1px solid;">PRUEBAS DE LABORATORIO</td>
                        <td style="width: 33.33%; border:none">DIAGNÓSTICOS POR IMÁGENES</td>
                    </tr>
                    <tr>
                        <td style="height: 60px; border:none; border-top: 1px solid; border-right: 1px solid">
                            @if ($procedimientos->count()>0)
                                @foreach ($procedimientos as $pro)
                                    {{ $pro->Codigo}} {{ $pro->procedimiento->Nombre}}<br>
                                @endforeach
                            @else
                                <img src="{{ imgInline('build/img/refcon-no-content2.png') }}" height="100%" width="100%" alt="no-dx">
                            @endif
                        </td>
                        <td style="border:none; border-top: 1px solid; border-right: 1px solid">
                            @if ($laboratorio->count()>0)
                                @foreach ($laboratorio as $lab)
                                    {{ $lab->Codigo}} {{ $lab->procedimiento->Nombre}}<br>
                                @endforeach
                            @else
                                <img src="{{ imgInline('build/img/refcon-no-content2.png') }}" height="100%" width="100%" alt="no-dx">
                            @endif
                        </td>
                        <td style="border:none; border-top: 1px solid">
                            @if ($imagenes->count()>0)
                                @foreach ($imagenes as $imagen)
                                    {{ $imagen->Codigo}} {{ $imagen->procedimiento->Nombre}}<br>
                                @endforeach
                            @else
                                <img src="{{ imgInline('build/img/refcon-no-content2.png') }}" height="100%" width="100%" alt="no-dx">
                            @endif
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="2" class="text-center text-bold bg-yellow">DIAGNÓSTINO</td>
            <td colspan="14" style="height: 60px; vertical-align: top;">
                @if ($diagnosticosEgreso->count())
                    <table class="table table-condensed">
                        @foreach ($diagnosticosEgreso as $dx)
                            <tr>
                                <td style="border: none;" width="40" class="text-bold">DX {{ $dx->NumeroDx }}</td>
                                <td style="border: none;">{{ $dx->Diagnostico->Codigo ?? ''}} {{ $dx->Diagnostico->Descripcion }}</td>
                                <td style="border: none;" width="120" class="text-bold">TIPO: {{ $dx->TipoDx->Descripcion }}</td>
                            </tr>
                        @endforeach
                    </table>
                @else
                    <img src="{{ imgInline('build/img/refcon-no-content2.png') }}" height="100%" width="100%" alt="no-dx">
                @endif
            </td>
        </tr>
        <tr>
            <td colspan="2" class="text-center text-bold bg-yellow">TRATAMIENTO</td>
            <td colspan="14" style="height: 60px; vertical-align: top;">
                @if ($tratamientos->count())
                    <table class="table table-condensed">
                        @foreach ($tratamientos as $tratamiento)
                            <tr>
                                <td style="border: none;" width="40" class="text-bold">{{ $tratamiento->Codigo }}</td>
                                <td style="border: none;">{{ $tratamiento->Medicamento->Nombre }}</td>
                                <td style="border: none;" width="100" class="text-bold">CANT: {{ $tratamiento->Cantidad }}</td>
                            </tr>
                        @endforeach
                    </table>
                @else
                    <img src="{{ imgInline('build/img/refcon-no-content2.png') }}" height="100%" width="100%" alt="no-dx">
                @endif
            </td>
        </tr>
        {{-- 4. DATOS DE LA CONTRAREFERENCIA --}}
        <tr>
            <td colspan="16" class="bg-gray text-bold">4. DATOS DE LA REFERENCIA</td>
        </tr>
        {{-- MOTIVO... --}}
        <tr>
            <td colspan="3" class="bg-gray text-bold">MOTIVO DE REFERENCIA</td>
            <td colspan="7">{{ $referencia->Motivo->Codigo }}.- {{ $referencia->Motivo->Descripcion }}</td>
            <td colspan="6" class="bg-gray text-bold" style="font-size: 8px;">NOTA/OBSERVACIONES</td>
        </tr>
        <tr>
            <td colspan="3" class="bg-gray text-bold">DETALLE DEL MOTIVO</td>
            <td colspan="7">{{ $referencia->MotivoDesripcion }}</td>
            <td colspan="6">{{ $referencia->NotasObs }}</td>
        </tr>
        {{-- ESPECIALIDA DESTINO... --}}
        <tr>
            <td colspan="4" class="bg-gray text-bold">ESPECIALIDAD DEL DESTINO</td>
            <td colspan="12">{{ $referencia->Especialidad->Descripcion }}</td>
        </tr>
        {{-- CONDICION PACIENTE --}}
        <tr>
            <td colspan="1" class="bg-gray text-bold text-center">CONDICIÓN <br> PACIENTE</td>
            <td colspan="3">
                <label>
                    <input type="checkbox" {{ $codigoCondicion == 'E' ? 'checked' : ''}} style="margin: 0 !important">
                    <span>ESTABLE</span>
                </label><br>

                <label>
                    <input type="checkbox" {{ $codigoCondicion == 'M' ? 'checked' : ''}} style="margin: 0 !important">
                    <span>MAL ESTADO</span>
                </label><br>

                <label>
                    <input type="checkbox" {{ $codigoCondicion == 'G' ? 'checked' : ''}} style="margin: 0 !important">
                    <span>GRAVE</span>
                </label>
            </td>
            <td colspan="1" class="bg-gray text-bold text-center">TIPO DE <br>TRANSPORTE</td>
            <td colspan="2">
                <label>
                    <input type="checkbox" {{ in_array('T', $transportes) ? 'checked' : ''}} style="margin: 0 !important">
                    <span>TERRESTRE</span>
                </label><br>

                <label>
                    <input type="checkbox" {{ in_array('A', $transportes) ? 'checked' : ''}} style="margin: 0 !important">
                    <span>AÉREO</span>
                </label><br>

                <label>
                    <input type="checkbox" {{ in_array('F', $transportes) ? 'checked' : ''}} style="margin: 0 !important">
                    <span>FLUVIAL</span>
                </label><br>

                <label>
                    <input type="checkbox" {{ in_array('M', $transportes) ? 'checked' : ''}} style="margin: 0 !important">
                    <span>MARÍTIMO</span>
                </label><br>
            </td>
            <td colspan="2" class="bg-gray text-bold text-center">CONDICIÓN DE LA <br>REFERENCIA</td>
            <td colspan="7">
                
                    <span class="margin:5px">FECHA EN QUE SERÁ ATENDIDO</span><br>
                    <span>HORA EN QUE SERÁ ATENDIDO</span><br>
                    <span>NOMBRE DE QUIÉN LO ATENDERÁ</span><br>
                    <span>NOMBRE CON QUIÉN COORDINÓ<br>
                    LA ATENCIÓN (ACEPTAR)</span><br>
                    <span>NOMBRE QUIÉN SOORDINÓ LA REFERENCIA</span>
                    
                
            </td>
        </tr>

        {{-- RESPONSABLES --}}
        <tr class="bg-gray text-bold">
            <td colspan="4">RESPONSABLE DE LA REF</td>
            <td colspan="4">RESPONSABLE DEL EESS</td>
            <td colspan="4">PERSONAL QUE ACOMPAÑA</td>
            <td colspan="4">PERSONAL QUE RECIBE</td>
        </tr>
        <tr class="bg-yellow text-bold">
            <td colspan="4">NOMBRE(S) Y APELLIDOS</td>
            <td colspan="4">NOMBRE(S) Y APELLIDOS</td>
            <td colspan="4">NOMBRE(S) Y APELLIDOS</td>
            <td colspan="4">NOMBRE(S) Y APELLIDOS</td>
        </tr>
        <tr>
            <td colspan="4">{{ $responsableSolicitud->NombresApellidos }}</td>
            <td colspan="4">{{ $responsableEstablecimiento->NombresApellidos }}</td>
            <td colspan="4">{{ $responsableAcompania->NombresApellidos }}</td>
            <td colspan="4">{{ $responsableRegistro->NombresApellidos }}</td>
        </tr>
        <tr class="bg-yellow text-bold">
            <td colspan="4">PROFESIÓN</td>
            <td colspan="4">PROFESIÓN</td>
            <td colspan="4">PROFESIÓN</td>
            <td colspan="4">PROFESIÓN</td>
        </tr>
        <tr>
            <td colspan="4">{{ $responsableSolicitud->Profesion->Descripcion }}</td>
            <td colspan="4">{{ $responsableEstablecimiento->Profesion->Descripcion }}</td>
            <td colspan="4">{{ $responsableAcompania->Profesion->Descripcion }}</td>
            <td colspan="4">{{ $responsableRegistro->Profesion->Descripcion }}</td>
        </tr>
        <tr class="bg-yellow text-bold">
            <td colspan="4">COLEGIO PROF.</td>
            <td colspan="4">COLEGIO PROF.</td>
            <td colspan="4">COLEGIO PROF.</td>
            <td colspan="4">COLEGIO PROF.</td>
        </tr>
        <tr>
            <td colspan="4">{{ $responsableSolicitud->Colegio->Descripcion }}</td>
            <td colspan="4">{{ $responsableEstablecimiento->Colegio->Descripcion }}</td>
            <td colspan="4">{{ $responsableAcompania->Colegio->Descripcion }}</td>
            <td colspan="4">{{ $responsableRegistro->Colegio->Descripcion }}</td>
        </tr>
        <tr class="text-bold">
            <td style="height: 30px" colspan="4">FIRMA Y SELLO</td>
            <td colspan="4">FIRMA Y SELLO</td>
            <td colspan="4">FIRMA Y SELLO</td>
            <td colspan="4">FIRMA Y SELLO</td>
        </tr>
        <tr>
            <td colspan="12">CONDICIÓN DEL USUARIO A LA LLEGADA AL ESTABLECIMIENTO DE SALUD DE DESTINO DE LA REFERENCIA </td>
            <td colspan="4">
                <label>
                    <input type="checkbox" style="margin: 0 !important">
                    <span>ESTABLE</span>
                </label>

                <label>
                    <input type="checkbox" style="margin: 0 !important">
                    <span>MAL ESTADO</span>
                </label>

                <label>
                    <input type="checkbox" style="margin: 0 !important">
                    <span>GRAVE</span>
                </label>
            </td>
        </tr>
</body>

</html>
