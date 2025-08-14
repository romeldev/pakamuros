<!-- Styles -->
<link href="{{ mix('css/style_pdf_print.css') }}" rel="stylesheet">

<table border="2" cellspacing="0" cellpadding="3" style="border-collapse: collapse; width: 100%; font-size: 12px;">
    <thead>
        <!-- Fila 1 -->
        <tr>
            <th></th>
            <th></th>
            <th colspan="34" style="font-weight: bold; text-align: center;">
                GOBIERNO REGIONAL DE CAJAMARCA <br>
                DIRECCIÓN REGIONAL DE SALUD <br>
                HOSPITAL GENERAL DE JAÉN
            </th>
        </tr>
        <tr></tr>
        <!-- Fila 3 -->
        <tr>
            <th></th>
            <th></th>
            <th colspan="30" style="font-weight: bold; text-align: center;">
                ANEXO 1: Formato de programación de los turnos del personal asistencial
            </th>
        </tr>
        <!-- Espacio -->
        <tr></tr>
        <!-- Datos del encabezado -->
        <tr>
            <td></td>
            <td></td>
            <td style="background-color: #e7e6e6; border: 1px solid black;"><strong>AÑO</strong></td>
            <td colspan="4" style="background-color: #e7e6e6; border: 1px solid black;">{{ $dataEncabezado->anio ?? '' }}</td>
            <td colspan="10"></td>
            <td colspan="4" style="background-color: #e7e6e6; border: 1px solid black;"><strong>DEPARTAMENTO</strong></td>
            <td style="background-color: #e7e6e6; border: 1px solid black;">{{ $dataEncabezado->departamento ?? '' }}</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td style="background-color: #e7e6e6; border: 1px solid black;"><strong>MES</strong></td>
            <td colspan="4" style="background-color: #e7e6e6; border: 1px solid black;">{{ $dataEncabezado->mes ?? '' }}</td>
            <td colspan="10" style="background-color: #e7e6e6; border: 1px solid black;"></td>
            <td colspan="4" style="background-color: #e7e6e6; border: 1px solid black;"><strong>SERVICIO</strong></td>
            <td style="background-color: #e7e6e6; border: 1px solid black;">{{ $dataEncabezado->servicio ?? '' }}</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td><strong>HOSPITAL</strong></td>
            <td colspan="4">{{ $dataEncabezado->hospital ?? '' }}</td>
            <td colspan="10"></td>
            <td colspan="2"><strong>DATOS DEL JEFE DE DEPARTAMENTO</strong></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td><strong>CATEGORÍA</strong></td>
            <td colspan="4">{{ $dataEncabezado->categoria ?? '' }}</td>
            <td colspan="10"></td>
            <td><strong>APELLIDOS</strong></td>
            <td>{{ $dataEncabezado->apellidos ?? '' }}</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td><strong>ESPECIALIDAD</strong></td>
            <td colspan="4">{{ $dataEncabezado->especialidad ?? '' }}</td>
            <td colspan="10"></td>
            <td><strong>NOMBRES</strong></td>
            <td>{{ $dataEncabezado->nombres ?? '' }}</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td><strong>CMP</strong></td>
            <td colspan="4">{{ $dataEncabezado->cmp ?? '' }}</td>
            <td colspan="10"></td>
            <td><strong>DNI</strong></td>
            <td>{{ $dataEncabezado->dni ?? '' }}</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td><strong>RNE</strong></td>
            <td colspan="4">{{ $dataEncabezado->rne ?? '' }}</td>
            <td colspan="10"></td>
            <td><strong>CEL</strong></td>
            <td>{{ $dataEncabezado->celular ?? '' }}</td>
        </tr>
        <!-- Espacio -->
        <tr></tr>
        <tr></tr>

        <!-- Encabezados de tabla principal -->
        <tr style="text-align: center; font-weight: bold; background-color: #e7e6e6;">
            <th rowspan="2" style="font-weight: bold; text-align: center; width: 10px">ITEM</th>
            <th rowspan="2" style="font-weight: bold; text-align: center; width: 15px">DNI</th>
            <th rowspan="2" style="font-weight: bold; text-align: center; width: 30px">APELLIDOS Y NOMBRES</th>
            <th rowspan="2" style="font-weight: bold; text-align: center; width: 15px">REGIMEN <br> LABORAL</th>
            <th rowspan="2" style="font-weight: bold; text-align: center; width: 10px">N° HORAS <br> TOTALES</th>
            {{-- <th>M</th> --}}
            @foreach($mesDias as $dia)
                <th>{{ $dia['nombre'] }}</th>
            @endforeach
        </tr>
        <tr>
            {{-- <th>1</th> --}}
            @foreach($mesDias as $dia)
                <th style="width: 5px">{{ $dia['dia'] }}</th>
            @endforeach
            <th>M</th>
            <th>T</th>
            <th>N</th>
            <th>GD</th>
            <th>GN</th>
            <th>M/T</th>
            <th>D</th>
            <th>V</th>
            <th>L</th>
            <th>F</th>
            <th>TC</th>
        </tr>
    </thead>
    <tbody>
        <!-- Datos de la tabla principal -->
        @foreach($data as $row)
    <tr>
        <td>{{ $row['index'] }}</td>
        <td>{{ $row['dni'] }}</td>
        <td>{{ $row['apellido_paterno'] . ' ' . $row['apellido_materno'] . ' ' . $row['nombres'] }}</td>
        <td>{{ $row['regimen_laboral'] }}</td>

        {{-- Total --}}
        <td>{{ $row['horas_totales'] }}</td>

        {{-- Días --}}
        @foreach($row['dias'] as $dia)
            <td>
                {{ $dia['codigo'] }}

                {{-- {{ $dia['codigo'] }}
                <small>({{ $dia['horas'] }})</small> --}}
            </td>
        @endforeach

        {{-- Horas por turno --}}
        @foreach($row['horas_por_turno'] as $horas)
            <td>{{ $horas }}</td>
        @endforeach

    </tr>
@endforeach
        <tr>
            <td colspan="2"></td>
            <td colspan="2" > TOTAL </td>
            <td>{{ $total_horas }}</td>
        </tr>
        <tr></tr>
        <tr>
            <td colspan="4">FECHA DE ELABORACIÓN: </td>
        </tr>
        <tr></tr>
        {{-- ------------------------- --}}
        <tr>
            <td></td>
            <td style="text-align: left;">LEYENDA:</td>
            <td></td>
            <td></td>
            <td colspan="3" style="text-align: center;">HORARIO</td>
            <td></td>
            <td></td>
            <td></td>
            <td colspan="4" style="text-align: center;">____________________________</td>
            <td colspan="9"></td>
            <td colspan="4" style="text-align: center;">___________________________</td>
        </tr>
        <tr>
            <td colspan="4"></td>
            <td>INGRESO</td>
            <td>SALIDA</td>
            <td>H</td>
            <td colspan="3"></td>
            <td colspan="4" style="text-align: center;">Firma del Coordinador</td>
            <td colspan="9"></td>
            <td colspan="4" style="text-align: center;">Firma del Jefe de Departamento</td>
        </tr>
        <tr>
            <td></td>
            <td>M</td>
            <td>TURNO MAÑANA</td>
            <td></td>
            <td>7:30 a. m.</td>
            <td>13:30 PM</td>
            <td>6h</td>
        </tr>
        <tr>
            <td></td>
            <td>T</td>
            <td>TURNO TARDE</td>
            <td></td>
            <td>13:30 PM</td>
            <td>19:30 PM</td>
            <td>6h</td>
        </tr>
        <tr>
            <td></td>
            <td>N</td>
            <td>TURNO NOCHE</td>
            <td></td>
            <td>7:30 p. m.</td>
            <td>7:30 a. m.</td>
            <td>12h</td>
        </tr>
        <tr>
            <td></td>
            <td>GD</td>
            <td>GUARDIA DIURNA</td>
            <td></td>
            <td>7:30 a. m.</td>
            <td>19:30 PM</td>
            <td>12h</td>
        </tr>
        <tr>
            <td></td>
            <td>GN</td>
            <td>GUARDIA NOCTURANA</td>
            <td></td>
            <td>7:30 p. m.</td>
            <td>7:30 a. m.</td>
            <td>12h</td>
        </tr>
        <tr>
            <td></td>
            <td>M/T</td>
            <td>MAÑANA/TARDE</td>
            <td></td>
            <td>7:30 a. m.</td>
            <td>19:30 PM</td>
            <td>12h</td>
        </tr>
        <tr>
            <td></td>
            <td>D</td>
            <td>DIA</td>
            <td></td>
            <td>7:30 a. m.</td>
            <td>19:30 PM</td>
            <td>12h</td>
        </tr>
        <tr>
            <td></td>
            <td>V</td>
            <td>VACACIONES</td>
            <td></td>
            <td colspan="3">FECHA DE INICIO Y FIN</td>
            <td colspan="3"></td>
            <td colspan="4" style="text-align: center;">_____________________________</td>
            <td colspan="9"></td>
            <td colspan="4" style="text-align: center;">_____________________________</td>
        </tr>
        <tr>
            <td></td>
            <td>L</td>
            <td>LICENCIA</td>
            <td></td>
            <td colspan="3">FECHA DE INICIO Y FIN</td>
            <td colspan="3"></td>
            <td colspan="4" style="text-align: center;">Firma del Jefe Unidad de Personal</td>
            <td colspan="9"></td>
            <td colspan="4" style="text-align: center;">Firma del Director del Hospital</td>
        </tr>
        <tr>
            <td></td>
            <td>TD</td>
            <td>MAÑANA/TARDE</td>
            <td></td>
            <td>7:30 a. m.</td>
            <td>19:30 PM</td>
            <td>12h</td>
        </tr>
        <tr>
            <td></td>
            <td>TN</td>
            <td>GUARDIA NOCTURANA</td>
            <td></td>
            <td>7:30 p. m.</td>
            <td>7:30 a. m.</td>
            <td>12h</td>
        </tr>
        <tr>
            <td></td>
            <td>F</td>
            <td colspan="4"></td>
        </tr>
        <tr>
            <td></td>
            <td>TC</td>
            <td>Turno Compensatorio</td>
            <td></td>
            <td>valencia</td>
            <td>6h</td>
        </tr>
        <tr></tr>
        <tr>
            <td></td>
            <td colspan="2">D.L. 276</td>
        </tr>
        <tr>
            <td></td>
            <td colspan="2">D.L.1057</td>
        </tr>
        <tr>
            <td></td>
            <td colspan="2">CONTRATO 276</td>
        </tr>
    </tbody>
</table>
