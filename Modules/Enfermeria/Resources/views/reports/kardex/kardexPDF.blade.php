<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Module Enfermeria</title>
    {!! cssInLine('css/style_pdf_print.css') !!}
    {{-- <link href="{{ mix('css/style_pdf_print.css') }}" rel="stylesheet"> --}}
    @php
        $axis_x = [];
        $maxElements = 4;
        $cellLess = $maxElements - $kardex->Seguimientos->count();
        $solicitudes = $kardex->Seguimientos
            ->map(function ($seg) {
                return $seg->SolicitudesEjecutadas;
            })
            ->flatten();
        $solicitudesLab = $solicitudes->whereIn('PuntoCarga.IdPuntoCarga', [2]);
        $solicitudesImg = $solicitudes->whereIn('PuntoCarga.IdPuntoCarga', [20, 21, 22, 23]);
        $solicitudesFiltered = $solicitudes->whereNotIn('PuntoCarga.IdPuntoCarga', [2, 20, 21, 22, 23]);
        $solicitudesGrouped = $solicitudesFiltered->groupBy('PuntoCarga.Descripcion');
        $interconsultas = $kardex->Seguimientos
            ->map(function ($seg) {
                return $seg->InterconsultasEjecutadas;
            })
            ->flatten();
    @endphp
</head>

<body>
    <table width="100%">
        {{-- PACIENTE --}}
        <tr>
            <th width="5%" class="border-none"></th>
            <th width="5%" class="border-none"></th>
            <th width="5%" class="border-none"></th>
            <th width="5%" class="border-none"></th>
            <th width="5%" class="border-none"></th>
            <th width="5%" class="border-none"></th>
            <th width="5%" class="border-none"></th>
            <th width="5%" class="border-none"></th>
            <th width="5%" class="border-none"></th>
            <th width="5%" class="border-none"></th>
            <th width="5%" class="border-none"></th>
            <th width="5%" class="border-none"></th>
            <th width="5%" class="border-none"></th>
            <th width="5%" class="border-none"></th>
            <th width="5%" class="border-none"></th>
            <th width="5%" class="border-none"></th>
            <th width="5%" class="border-none"></th>
            <th width="5%" class="border-none"></th>
            <th width="5%" class="border-none"></th>
            <th width="5%" class="border-none"></th>
        </tr>
        <tr>
            <th colspan="3" style="border-right: none;">
                <img src="{{ imgInLine('img/logo/grc.png') }}" width="100" height="80" />
            </th>
            <th colspan="10" class="text-center" style="border-left: none; border-right: none;">
                <div style="font-size: 3rem;">KARDEX DE ENFERMERÍA</div>
            </th>
            <th colspan="3" style="border-left: none;">
                <img src="{{ imgInLine('img/hosp-svg.jpg') }}" alt="" style="width: 120px; height: 40px;">
            </th>
            <th colspan="4" class="border-box text-center">
                ALERGIAS A MEDICAMENTOS <br>
                @if ($kardex->Atencion->Paciente->TieneAlergias == 'SI')
                    <label for="si" style="font-size: 1.3rem;">SI</label>
                    <input type="checkbox" name="si" checked>
                    <label for="no" style="font-size: 1.3rem;" class="pl-5">NO</label>
                    <input type="checkbox" name="no">
                @else
                    <label for="si" style="font-size: 1.3rem;">SI</label>
                    <input type="checkbox" name="si">
                    <label for="no" style="font-size: 1.3rem;" class="pl-5">NO</label>
                    <input type="checkbox" name="no" checked>
                @endif
                <br>
                {{ $kardex->Atencion->Paciente->Alergias }}
            </th>
        </tr>
        <tr>
            <th colspan="3" class="border-box">APELLIDO PATERNO</th>
            <th colspan="3" class="border-box">APELLIDO MATERNO</th>
            <th colspan="3" class="border-box">NOMBRES</th>
            <th colspan="2" class="border-box">EDAD</th>
            <th colspan="2" class="border-box">PESO</th>

            <th colspan="3" class="border-box">GRUPO SANGUINEO Y FACTOR</th>
            <th colspan="2" class="border-box">FECHA INGRESO</th>
            <th colspan="2" class="border-box">HORA INGRESO</th>
        </tr>
        <tr>
            <td colspan="3" class="border-box  text-center" style="text-transform: uppercase;">
                {{ $kardex->Atencion->Paciente->ApellidoPaterno }}</td>
            <td colspan="3" class="border-box text-center" style="text-transform: uppercase;">
                {{ $kardex->Atencion->Paciente->ApellidoMaterno }}</td>
            <td colspan="3" class="border-box text-center" style="text-transform: uppercase;">
                {{ $kardex->Atencion->Paciente->Nombres }}
            </td>
            <td colspan="2" class="border-box text-center" style="text-transform: uppercase;">
                {{ $kardex->Atencion->Paciente->EdadText }}
            </td>
            <td colspan="2" class="border-box text-center" style="text-transform: uppercase;">
                {{ $kardex->Atencion->AtencionCe->TriajePeso }}</td>
            <td colspan="3" class="border-box text-center" style="text-transform: uppercase;">
                {{ $kardex->Atencion->Paciente->GrupoSanguineoCalc }}
                {{ $kardex->Atencion->Paciente->FactorRhCalc }}
            </td>
            <td colspan="2" class="border-box text-center" style="text-transform: uppercase;">
                {{ $kardex->Atencion->FechaIngreso->format('d-m-Y') }}</td>
            <td colspan="2" class="border-box text-center" style="text-transform: uppercase;">
                {{ $kardex->Atencion->HoraIngreso }}</td>
        </tr>
        <tr>
            <th colspan="3" class="border-box">UPSS</th>
            <th colspan="3" class="border-box">SERVICIO</th>
            <th class="border-box">PISO</th>
            <th class="border-box">N°CAMA</th>
            <th colspan="4" class="border-box">N°HC</th>
            <th colspan="4" class="border-box">TIPO DE SEGURO</th>
            <th colspan="4" class="border-box">NRO DE SEGURO</th>
        </tr>
        <tr>
            <td colspan="3" class="border-box text-center" style="text-transform: uppercase;">
                {{ $kardex->Servicio->Especialidad->Nombre }}
            </td>
            <td colspan="3" class="border-box text-center" style="text-transform: uppercase;">
                {{ $kardex->Servicio->Nombre }}
            </td>
            <td class="border-box text-center" style="text-transform: uppercase;">
                {{ $kardex->Piso }}</td>
            <td class="border-box text-center" style="text-transform: uppercase;">
            </td>

            <td colspan="4" class="border-box text-center" style="text-transform: uppercase;">
                {{ $kardex->Atencion->Paciente->NroDocumento }}</td>
            <td colspan="4" class="border-box text-center" style="text-transform: uppercase;">
                {{ $kardex->FuenteFinanciamiento->Descripcion }}</td>
            <td colspan="4" class="border-box text-center" style="text-transform: uppercase;">
                {{ $kardex->CodigoAsegurado }}</td>
        </tr>
        <tr>
            <th colspan="6" class="border-box">DIAGNOSTICO MÉDICO</th>
            <th colspan="6" class="border-box">DIAGNOSTICO ENFERMERIA</th>
            <th colspan="8" class="border-box">GRADO DE DEPENDENCIA</th>
        </tr>
        <tr>
            <td colspan="6" class="border-box" style="text-transform: uppercase;">
                {{ $kardex->Diagnosticos->map(function ($medicamento) {
                        return "($medicamento->CodigoCIE10) $medicamento->Descripcion";
                    })->implode(', ') }}
            </td>
            <td colspan="6" class="border-box" style="text-transform: uppercase;">
                {{ collect($kardex->DiagnosticosEnf)->implode(', ') }}
            </td>
            <td colspan="8" class="border-box text-center" style="text-transform: uppercase;">
                {{ $kardex->GradoDependencia->Descripcion }}</td>
        </tr>
        <tr>
            <th colspan="8" class="border-box">FECHA INICIO Y SUSPENSION DE TEREAPEUTICA</th>
            @foreach ($kardex->Seguimientos as $key => $row)
                @php($axis_x[$key] = $row)
                <td colspan="3" class="border-box text-center">{{ $row->FechaApertura->format('d-m-Y') }}</td>
            @endforeach
            @for ($i = 0; $i < $cellLess; $i++)
                <td colspan="3" class="border-box text-center"></td>
            @endfor
        </tr>
        <tr>
            <th colspan="8" class="border-box">DIETA</th>
            @foreach ($kardex->Seguimientos as $row)
                <td colspan="3" class="border-box text-center">{{ $row->Dieta }}</td>
            @endforeach
            @for ($i = 0; $i < $cellLess; $i++)
                <td colspan="3" class="border-box text-center"></td>
            @endfor
        </tr>
        <tr>
            <th colspan="5" class="border-box">SOLUCIONES PARENTALES / HEMOPARENTALES</th>
            <th colspan="1" class="border-box">VIA</th>
            <th colspan="2" class="border-box">FRECUENCIA</th>
            <th colspan="12" class="border-box">HORARIO DE ADMINISTRACIÓN</th>
        </tr>
        @foreach ($kardex->Soluciones as $row)
            <tr>
                <td colspan="5" class="border-box text-center">{{ $row->Solucion }}</td>
                <td colspan="1" class="border-box text-center">{{ $row->Via->Descripcion }}</td>
                <td colspan="2" class="border-box text-center">{{ $row->FrecuenciaText }}</td>
                @foreach ($axis_x as $seg)
                    <td colspan="3" class="border-box text-center">
                        <div class="admin-row">
                            @foreach ($row->Administraciones->where('IdSeguimiento', $seg->IdSeguimiento) as $key => $admin)
                                <div class="admin-cell">
                                    @include('enfermeria::reports.kardex.components.administracion', [
                                        'text' => intToRoman($key + 1),
                                        'tipo' =>
                                            $admin->Solucion->IdTipoSolucion == 1 ? 'parenteral' : 'hemoderivado',
                                        'textColor' => $admin->Turno->Color,
                                        'admin' => $admin,
                                    ])
                                </div>
                            @endforeach
                        </div>
                    </td>
                @endforeach
                @for ($i = 0; $i < $cellLess; $i++)
                    <td colspan="3" class="border-box text-center"></td>
                @endfor
            </tr>
        @endforeach
        <tr>
            <th colspan="4" class="border-box">MEDICAMENTOS</th>
            <th colspan="1" class="border-box">DOSIS</th>
            <th colspan="1" class="border-box">VIA</th>
            <th colspan="2" class="border-box">FRECUENCIA</th>
            <th colspan="12" class="border-box">HORARIO DE ADMINISTRACIÓN</th>
        </tr>
        @foreach ($kardex->Medicamentos as $row)
            <tr>
                <td colspan="4" class="border-box text-center">{{ $row->Insumo->CodigoNombre }}</td>
                <td colspan="1" class="border-box text-center">{{ $row->DosisUnitaria }}</td>
                <td colspan="1" class="border-box text-center">{{ $row->Via->Descripcion }}</td>
                <td colspan="2" class="border-box text-center">{{ $row->FrecuenciaText }}</td>
                @foreach ($axis_x as $seg)
                    <td colspan="3" class="border-box text-center">
                        <div class="admin-row">
                            @foreach ($row->Administraciones->where('IdSeguimiento', $seg->IdSeguimiento) as $key => $admin)
                                <div class="admin-cell">
                                    @include('enfermeria::reports.kardex.components.administracion', [
                                        'text' => $admin->FechaHoraEjecucion->format('H'),
                                        'textColor' => $admin->Turno->Color,
                                        'admin' => $admin,
                                    ])
                                </div>
                            @endforeach
                        </div>
                    </td>
                @endforeach
                @for ($i = 0; $i < $cellLess; $i++)
                    <td colspan="3" class="border-box text-center"></td>
                @endfor
            </tr>
        @endforeach
        <tr>
            <th colspan="5" rowspan="2" class="border-box">EXAMENES DE AYUDA AL DIAGNOSTICO</th>
            <th colspan="3" class="border-box">LABORATORIO</th>
            @foreach ($axis_x as $seg)
                <td colspan="3" class="border-box text-left">
                    @foreach (collect($solicitudesLab)->where('IdSeguimiento', $seg->IdSeguimiento) as $key => $admin)
                        @include('enfermeria::reports.kardex.components.administracion', [
                            'text' => $admin->Item->Nombre,
                            'textColor' => $admin->Turno->Color,
                            'admin' => $admin,
                        ])
                    @endforeach
                </td>
            @endforeach
            @for ($i = 0; $i < $cellLess; $i++)
                <td colspan="3" class="border-box text-center"></td>
            @endfor
        </tr>
        <tr>
            <th colspan="3" class="border-box">IMÁGENES</th>
            @foreach ($axis_x as $seg)
                <td colspan="3" class="border-box text-left">
                    @foreach (collect($solicitudesImg)->where('IdSeguimiento', $seg->IdSeguimiento) as $key => $admin)
                        @include('enfermeria::reports.kardex.components.administracion', [
                            'text' => $admin->Item->Nombre,
                            'textColor' => $admin->Turno->Color,
                            'admin' => $admin,
                        ])
                    @endforeach
                </td>
            @endforeach
            @for ($i = 0; $i < $cellLess; $i++)
                <td colspan="3" class="border-box text-center"></td>
            @endfor
        </tr>
        <tr>
            <th colspan="8" class="border-box">REGISTRO DE INTERCONSULTAS</th>
            @foreach ($axis_x as $seg)
                <td colspan="3" class="border-box text-left">
                    @foreach (collect($interconsultas)->where('IdSeguimiento', $seg->IdSeguimiento) as $key => $admin)
                        @include('enfermeria::reports.kardex.components.administracion', [
                            'text' => $admin->EspecialidadSolicitada->Nombre,
                            'textColor' => $admin->Turno->Color,
                            'admin' => $admin,
                        ])
                    @endforeach
                </td>
            @endforeach
            @for ($i = 0; $i < $cellLess; $i++)
                <td colspan="3" class="border-box text-center"></td>
            @endfor
        </tr>
        <tr>
            <th colspan="8" class="border-box">REGISTRO DE PRUEBAS ESPECIALES(ECO, BIOPSIA, OTROS)</th>
            @foreach ($axis_x as $seg)
                <td colspan="3" class="border-box text-center">
                    @foreach ($solicitudesGrouped as $key => $row)
                        @foreach (collect($row)->where('IdSeguimiento', $seg->IdSeguimiento) as $key => $admin)
                            @include('enfermeria::reports.kardex.components.administracion', [
                                'text' => $admin->Item->Nombre,
                                'textColor' => $admin->Turno->Color,
                                'admin' => $admin,
                            ])
                        @endforeach
                    @endforeach
                </td>
            @endforeach
            @for ($i = 0; $i < $cellLess; $i++)
                <td colspan="3" class="border-box text-center"></td>
            @endfor
        </tr>
        @include('enfermeria::reports.kardex.components.intervenciones', [
            'kardex' => $kardex,
            'axis_x' => $axis_x,
            'cellLess' => $cellLess,
        ])
        <tr style="height:150px">
            <th colspan="5" rowspan="2" class="border-box">FIRMA Y SELLO DE ENFERMERA(O) RESPONSABLE</th>
            <th colspan="3" class="border-box">TURNO DIURNO</th>
            @for ($i = 0; $i < $maxElements; $i++)
                <td colspan="3" class="border-box text-center"></td>
            @endfor
        </tr>
        <tr style="height:150px">
            <th colspan="3" class="border-box">TURNO NOCHE</th>
            @for ($i = 0; $i < $maxElements; $i++)
                <td colspan="3" class="border-box text-center"></td>
            @endfor
        </tr>
    </table>
</body>

</html>
<style>
    .admin-row {
        display: -webkit-inline-box;
        display: flex;
        -webkit-box-pack: center;
        justify-content: center;
    }

    .admin-row>div {
        -webkit-box-flex: 1;
        -webkit-flex: 1;
        flex: 1;
    }

    .admin-row>div:last-child {
        margin-right: 0;
    }

    .admin-col {
        display: flex;
        flex-direction: column;
        /* Ajusta según el ancho deseado */
        border: 1px solid #ccc;
        padding: 10px;
        background-color: #f9f9f9;
    }

    .vertical-text {
        -webkit-transform: rotate(270deg);
        -webkit-transform-origin: center bottom auto;
    }

    th,
    td {
        padding-bottom: 4px;
        padding-top: 4px;
    }
</style>
