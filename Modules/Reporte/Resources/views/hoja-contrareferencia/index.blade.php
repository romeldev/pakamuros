<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>CONTRAREFERENCIA</title>

    {{-- <link rel="stylesheet" href="{{ asset('build/css/refcon.css') }}"> --}}
    {!! cssInLine('build/css/refcon.css') !!}
</head>

<body>
    @php
        $paciente = $contrareferencia->SolicitudPaciente;
        $cita = $contrareferencia->SolicitudCita;
        $responsable = $contrareferencia->ResponsableSolicitud;

        $diagnosticosOrigen = $contrareferencia->SolicitudDiagnosticos->where('Tipo', 'O');
        $diagnosticosIngreso = $contrareferencia->SolicitudDiagnosticos->where('Tipo', 'I');
        $diagnosticosEgreso = $contrareferencia->SolicitudDiagnosticos->where('Tipo', 'E');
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
        </tr>
        {{-- 1. DATOS GENERALES --}}
        <tr>
            <td colspan="15" class="bg-gray text-bold text-center">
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
            <td rowspan="2" class="text-center">{{ $contrareferencia->FechaRegistro->format('h:i:s') }}</td>
            <td colspan="4" rowspan="2" class="text-center"></td>
            <td colspan="3" rowspan="2" class="bg-gray text-bold text-center">N° HOJA DE REFERENCIA</td>
            <td colspan="2" rowspan="2" class="text-center">{{ $contrareferencia->NroReferenciaOrigen }}</td>
        </tr>
        <tr>
            <td class="text-center">{{ $contrareferencia->FechaRegistro->format('Y') }}</td>
            <td class="text-center">{{ $contrareferencia->FechaRegistro->format('m') }}</td>
            <td class="text-center">{{ $contrareferencia->FechaRegistro->format('d') }}</td>
        </tr>
        {{-- Código IPRESS --}}
        <tr>
            <td colspan="2" class="bg-gray text-bold">Código IPRESS</td>
            <td colspan="6" class="bg-gray text-bold">ESTABLECIMIENTO DE SALUD DE ORIGEN</td>
            <td colspan="2" class="bg-gray text-bold">Código IPRESS</td>
            <td colspan="5" class="bg-gray text-bold">ESTABLECIMIENTO DE SALUD DE DESTINO</td>
        </tr>
        <tr>
            <td colspan="2" class="text-center">{{ $contrareferencia->IpressOrigen->CodigoSusalud }}</td>
            <td colspan="6">{{ $contrareferencia->IpressOrigen->Nombre }}</td>
            <td colspan="2" class="text-center">{{ $contrareferencia->IpressDestino->CodigoSusalud }}</td>
            <td colspan="5">{{ $contrareferencia->IpressDestino->Nombre }}</td>
        </tr>
        {{-- SERVICIO ORIGEN... --}}
        <tr>
            <td colspan="8" class="bg-gray text-bold">SERVICIO ORIGEN DE LA CONTRAREFERENCIA (UPS)</td>
            <td colspan="7" class="bg-gray text-bold">SERVICIO DESTINO DE LA CONTRAREFERENCIA (UPS)</td>
        <tr></tr>
        <tr>
            <td colspan="8">{{ $contrareferencia->UpssOrigen->Descripcion }}</td>
            <td colspan="7">{{ $contrareferencia->UpssDestino->Descripcion }}</td>
        <tr></tr>
        {{-- 2. IDENTIFICACIÓN DEL PACIENTE --}}
        <tr>
            <td colspan="15" class="bg-gray text-bold text-center">2. IDENTIFICACIÓN DEL PACIENTE</td>
        </tr>
        {{-- TIPO DOC. --}}
        <tr>
            {{-- <td class="bg-yellow text-bold" style="font-size: 8px;"> --}}
            <td class="bg-yellow text-bold">
                <div>TIPO DOC.</div>
            </td>
            <td colspan="2" class="text-center">{{ $paciente->Documento->Descripcion }}</td>
            <td class="bg-yellow text-bold">N° DOC</td>
            <td class="text-center">{{ $paciente->NroDocumento }}</td>
            <td class="text-center">
                <label>
                    <span>RN</span>
                    <input type="checkbox" style="margin: 0 !important">
                </label>
            </td>
            <td colspan="2" class="bg-yellow text-bold">FINANCIADOR</td>
            <td colspan="2" class="text-center">{{ $cita->Financiador->Descripcion }}</td>
            <td class="bg-yellow text-bold text-center">
                <div>N°AFILIACIÓN</div>
            </td>
            <td colspan="2" class="text-center">{{ $cita->NroSeguro }}</td>
            <td class="bg-yellow text-bold text-center">
                <div style="width: 50px !important; background: none;">N° HCL</div>
            </td>
            <td class="text-center">{{ $paciente->NroHistoria }}</td>
        </tr>
        {{-- APELLIDO... --}}
        <tr>
            <td colspan="2" class="bg-yellow text-bold">
                <div style="width: 120px !important; background: none;">APELLIDO PATERNO</div>
            </td>
            <td colspan="2">{{ $paciente->ApellidoPaterno }}</td>
            <td colspan="2" class="bg-yellow text-bold">
                <div>APELLIDO MATERNO</div>
            </td>
            <td colspan="2">{{ $paciente->ApellidoMaterno }}</td>
            <td colspan="2" class="bg-yellow text-bold">NOMBRE(S)</td>
            <td colspan="5">{{ $paciente->Nombres }}</td>
        </tr>
        {{-- SEXO... --}}
        <tr>
            <td class="bg-yellow text-bold">SEXO</td>
            <td colspan="2" class="text-center">{{ $paciente->Sexo->Descripcion }}</td>
            <td colspan="2" class="bg-yellow text-bold">
                <div style="width: 120px !important; background: none;">FECHA NACIMIENTO</div>    
            </td>
            <td colspan="2" class="text-center">{{ $paciente->FechaNacimiento->format('d/m/Y') }}</td>
            <td class="bg-yellow text-bold">EDAD</td>
            <td colspan="7" class="text-center">{{ $paciente->EdadTextDetail }}</td>
        </tr>
        {{-- DOMICILIO... --}}
        <tr>
            <td colspan="2" class="bg-yellow text-bold">DOMICILIO</td>
            <td colspan="5">{{ $paciente->Direccion }}</td>
            <td colspan="3" class="bg-yellow text-bold">DPTO./PROV./DIST.</td>
            <td colspan="5">
                @if ($paciente->UbigeoActual)
                    {{ $paciente->DistritoActual->Provincia->Departamento->Nombre }} /
                    {{ $paciente->DistritoActual->Provincia->Nombre }} /
                    {{ $paciente->DistritoActual->Nombre }}
                @endif
            </td>
        </tr>
        {{-- 3. RESUMEN DE HISTORIA CLÍNICA --}}
        <tr>
            <td colspan="15" class="bg-gray text-bold text-center">3. RESUMEN DE HISTORIA CLÍNICA</td>
        </tr>
        <tr>
            <td colspan="2" class="text-center text-bold bg-yellow">DIAGNÓSTINO DE <br> ORIGEN</td>
            <td colspan="13" style="height: 123px; vertical-align: top;">
                @if ($diagnosticosOrigen->count())
                    <table class="table table-condensed">
                        @foreach ($diagnosticosOrigen as $dx)
                            <tr>
                                <td style="border: none;" width="40" class="text-bold">DX {{ $dx->NumeroDx }}</td>
                                <td style="border: none;">{{ $dx->Diagnostico->Descripcion }}</td>
                                <td style="border: none;" width="100" class="text-bold">TIPO: {{ $dx->TipoDx->Descripcion }}</td>
                            </tr>
                        @endforeach
                    </table>
                @else
                    <img src="{{ imgInline('build/img/refcon-no-content2.png') }}" height="100%" width="100%" alt="no-dx">
                @endif
            </td>
        </tr>
        <tr>
            <td colspan="2" class="text-center text-bold bg-yellow">DIAGNÓSTINO DE <br> INGRESO</td>
            <td colspan="13" style="height: 123px; vertical-align: top;">
                @if ($diagnosticosIngreso->count())
                    <table class="table table-condensed">
                        @foreach ($diagnosticosIngreso as $dx)
                            <tr>
                                <td style="border: none;" width="40" class="text-bold">DX {{ $dx->NumeroDx }}</td>
                                <td style="border: none;">{{ $dx->Diagnostico->Descripcion }}</td>
                                <td style="border: none;" width="100" class="text-bold">TIPO: {{ $dx->TipoDx->Descripcion }}</td>
                            </tr>
                        @endforeach
                    </table>
                @else
                    <img src="{{ imgInline('build/img/refcon-no-content2.png') }}" height="100%" width="100%" alt="no-dx">
                @endif
            </td>
        </tr>
        <tr>
            <td colspan="2" class="text-center text-bold bg-yellow">DIAGNÓSTINO DE <br> EGRESO</td>
            <td colspan="13" style="height: 123px; vertical-align: top;">
                @if ($diagnosticosEgreso->count())
                    <table class="table table-condensed">
                        @foreach ($diagnosticosEgreso as $dx)
                            <tr>
                                <td style="border: none;" width="40" class="text-bold">DX {{ $dx->NumeroDx }}</td>
                                <td style="border: none;">{{ $dx->Diagnostico->Descripcion }}</td>
                                <td style="border: none;" width="100" class="text-bold">TIPO: {{ $dx->TipoDx->Descripcion }}</td>
                            </tr>
                        @endforeach
                    </table>
                @else
                    <img src="{{ imgInline('build/img/refcon-no-content2.png') }}" height="100%" width="100%" alt="no-dx">
                @endif
            </td>
        </tr>
        <tr>
            <td colspan="2" class="text-center text-bold bg-yellow">TRATAMIENTO <br> REALIZADO</td>
            <td colspan="13" style="height: 123px; vertical-align: top;"></td>
        </tr>
        {{-- 4. DATOS DE LA CONTRAREFERENCIA --}}
        <tr>
            <td colspan="15" class="bg-gray text-bold text-center">4. DATOS DE LA CONTRAREFERENCIA</td>
        </tr>
        {{-- ORIGEN... --}}
        <tr>
            <td colspan="3" class="bg-yellow text-bold">ORIGEN DE LA REFERENCIA</td>
            <td colspan="6">{{ $contrareferencia->IpressDestino->Nombre }}</td>
            <td colspan="3" class="bg-yellow text-bold" style="font-size: 8px;">CALIFICACIÓN DE LA REFERENCIA</td>
            <td colspan="3">{{ $contrareferencia->Calificacion->Descripcion }}</td>
        </tr>
        {{-- SERVICIO... --}}
        <tr>
            <td colspan="4" class="bg-yellow text-bold">SERVICIO QUE CONTRAREFIERE</td>
            <td colspan="11">{{ $contrareferencia->UpssOrigen->Descripcion }}</td>
        </tr>
        {{-- ESPECIALIDAD... --}}
        <tr>
            <td colspan="6" class="bg-yellow text-bold">ESPECIALIDAD QUE ORDENA LA CONTRAREFERENCIA</td>
            <td colspan="9">{{ $contrareferencia->Especialidad->Descripcion }}</td>
        </tr>
        {{-- RECOMENDACIONES... --}}
        <tr>
            <td colspan="15" class="bg-gray text-bold text-center">RECOMENDACIONES E INDICACIONES PARA EL SEGUIMIENTO</td>
        </tr>
        <tr>
            <td colspan="15" style="height: 100px; vertical-align: top;">
                @if ($contrareferencia->Recomendaciones)
                    <div>{{ $contrareferencia->Recomendaciones }}</div>
                @endif
                {{-- @if ($contrareferencia->NotasObs)
                    <div>{{ $contrareferencia->NotasObs }}</div>
                @endif --}}
            </td>
        </tr>
        {{-- CONDICION... --}}
        <tr>
            <td colspan="5" class="bg-gray text-bold text-center">CONDICIÓN DEL USUARIO</td>
            <td colspan="10" class="bg-gray text-bold text-center">RESPONSABLE DE LA CONTRAREFERENCIA</td>
        </tr>
        <tr>
            <td colspan="5" rowspan="6" class="text-center">{{ $contrareferencia->Condicion->Descripcion }}</td>
            <td colspan="7" class="bg-yellow text-bold">NOMBRE(S) Y APELLIDOS</td>
            <td colspan="3" rowspan="6" style="vertical-align: bottom;" class="text-center">FIRMA Y SELLO</td>
        </tr>
        <tr>
            <td colspan="7">{{ "{$responsable->Nombres}, {$responsable->ApellidoPaterno} {$responsable->ApellidoMaterno}" }}</td>
        </tr>
        <tr>
            <td colspan="7" class="bg-yellow text-bold">PROFECIÓN</td>
        </tr>
        <tr>
            <td colspan="7">{{ $responsable->Profesion->Descripcion }}</td>
        </tr>
        <tr>
            <td colspan="7" class="bg-yellow text-bold">COLEGIO PROF.</td>
        </tr>
        <tr>
            <td colspan="7">{{ $responsable->Colegio->Descripcion }}</td>
        </tr>
    </table>
</body>

</html>
