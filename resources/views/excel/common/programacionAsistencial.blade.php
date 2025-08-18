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
            <td colspan="4" style="border: solid 1px black; text-align: left;">{{ $dataEncabezado->anio ?? '' }}</td>
            <td colspan="10"></td>
            <td colspan="4" style="background-color: #e7e6e6; border: 1px solid black;"><strong>DEPARTAMENTO</strong></td>
            <td colspan="6" style="border: solid 1px black; text-align: left;">{{ $dataEncabezado->departamento ?? '' }}</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td style="background-color: #e7e6e6; border: 1px solid black;"><strong>MES</strong></td>
            <td colspan="4" style="border: solid 1px black; text-align: left;">{{ $dataEncabezado->mes ?? '' }}</td>
            <td colspan="10"></td>
            <td colspan="4" style="background-color: #e7e6e6; border: 1px solid black;"><strong>SERVICIO (UPS)</strong></td>
            <td colspan="6" style="border: solid 1px black; text-align: left;">{{ $dataEncabezado->servicio ?? '' }}</td>
        </tr>
        <tr></tr>
        <tr>
            <td></td>
            <td></td>
            <td style="background-color: #e7e6e6; border: 1px solid black;"><strong>HOSPITAL</strong></td>
            <td colspan="4" style="border: solid 1px black; text-align: left;">{{ $dataEncabezado->hospital ?? '' }}</td>
            <td colspan="10"></td>
            <td colspan="10" style="border-bottom: 1px solid black;"><strong>DATOS DEL JEFE DE DEPARTAMENTO</strong></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td style="background-color: #e7e6e6; border: 1px solid black;"><strong>CATEGORÍA</strong></td>
            <td colspan="4" style="border: solid 1px black; text-align: left;">{{ $dataEncabezado->categoria ?? '' }}</td>
            <td colspan="10"></td>
            <td colspan="4" style="background-color: #e7e6e6; border: 1px solid black;"><strong>APELLIDOS</strong></td>
            <td colspan="6" style="border: solid 1px black; text-align: left;">{{ $dataEncabezado->apellidos ?? '' }}</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td style="background-color: #e7e6e6; border: 1px solid black;"><strong>ESPECIALIDAD</strong></td>
            <td colspan="4" style="border: solid 1px black; text-align: left;">{{ $dataEncabezado->especialidad ?? '' }}</td>
            <td colspan="10"></td>
            <td colspan="4" style="background-color: #e7e6e6; border: 1px solid black;"><strong>NOMBRES</strong></td>
            <td colspan="6" style="border: solid 1px black; text-align: left;">{{ $dataEncabezado->nombres ?? '' }}</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td style="background-color: #e7e6e6; border: 1px solid black;"><strong>CMP</strong></td>
            <td colspan="4" style="border: solid 1px black; text-align: left;">{{ $dataEncabezado->cmp ?? '' }}</td>
            <td colspan="10"></td>
            <td colspan="4" style="background-color: #e7e6e6; border: 1px solid black;"><strong>DNI</strong></td>
            <td colspan="6" style="border: solid 1px black; text-align: left;">{{ $dataEncabezado->dni ?? '' }}</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td style="background-color: #e7e6e6; border: 1px solid black;"><strong>RNE</strong></td>
            <td colspan="4" style="border: solid 1px black; text-align: left;">{{ $dataEncabezado->rne ?? '' }}</td>
            <td colspan="10"></td>
            <td colspan="4" style="background-color: #e7e6e6; border: 1px solid black;"><strong>CEL</strong></td>
            <td colspan="6" style="border: solid 1px black; text-align: left;">{{ $dataEncabezado->celular ?? '' }}</td>
        </tr>
        <!-- Espacio -->
        <tr></tr>
        <tr></tr>

        <!-- Encabezados de tabla principal -->
        <tr style="text-align: center; font-weight: bold; background-color: #e7e6e6;">
            <th rowspan="2" style="background-color: #e7e6e6; border: 1px solid black; font-weight: bold; text-align: center; width: 10px;">ITEM</th>
            <th rowspan="2" style="background-color: #e7e6e6; border: 1px solid black; font-weight: bold; text-align: center; width: 15px">DNI</th>
            <th rowspan="2" style="background-color: #e7e6e6; border: 1px solid black; font-weight: bold; text-align: center; width: 30px">APELLIDOS Y NOMBRES</th>
            <th rowspan="2" style="background-color: #e7e6e6; border: 1px solid black; font-weight: bold; text-align: center; width: 15px">REGIMEN <br> LABORAL</th>
            <th rowspan="2" style="background-color: #e7e6e6; border: 1px solid black; font-weight: bold; text-align: center; width: 10px">N° HORAS <br> TOTALES</th>
            {{-- <th>M</th> --}}
            @foreach($mesDias as $dia)
                <th style="background-color: #e7e6e6; border: 1px solid black; font-weight: bold; text-align: center;">{{ $dia['nombre'] }}</th>
            @endforeach
        </tr>
        <tr>
            {{-- <th>1</th> --}}
            @foreach($mesDias as $dia)
                <th style="background-color: #e7e6e6; border: 1px solid black; font-weight: bold; text-align: center; width: 5px">{{ $dia['dia'] }}</th>
            @endforeach
            <th style="background-color: #e7e6e6; border: 1px solid black; font-weight: bold; text-align: center; width: 5px">M</th>
            <th style="background-color: #e7e6e6; border: 1px solid black; font-weight: bold; text-align: center; width: 5px">T</th>
            <th style="background-color: #e7e6e6; border: 1px solid black; font-weight: bold; text-align: center; width: 5px">N</th>
            <th style="background-color: #e7e6e6; border: 1px solid black; font-weight: bold; text-align: center; width: 5px">GD</th>
            <th style="background-color: #e7e6e6; border: 1px solid black; font-weight: bold; text-align: center; width: 5px">GN</th>
            <th style="background-color: #e7e6e6; border: 1px solid black; font-weight: bold; text-align: center; width: 5px">M/T</th>
            <th style="background-color: #e7e6e6; border: 1px solid black; font-weight: bold; text-align: center; width: 5px">D</th>
            <th style="background-color: #e7e6e6; border: 1px solid black; font-weight: bold; text-align: center; width: 5px">V</th>
            <th style="background-color: #e7e6e6; border: 1px solid black; font-weight: bold; text-align: center; width: 5px">L</th>
            <th style="background-color: #e7e6e6; border: 1px solid black; font-weight: bold; text-align: center; width: 5px">F</th>
            <th style="background-color: #e7e6e6; border: 1px solid black; font-weight: bold; text-align: center; width: 5px">TC</th>
        </tr>
    </thead>
    <tbody>
        <!-- Datos de la tabla principal -->
        @foreach($data as $row)
            <tr>
                <td style="border: 1px solid black; text-align: center;">{{ $row['index'] }}</td>
                <td style="border: 1px solid black; text-align: center;">{{ $row['dni'] }}</td>
                <td style="border: 1px solid black; text-align: left;">{{ $row['apellido_paterno'] . ' ' . $row['apellido_materno'] . ' ' . $row['nombres'] }}</td>
                <td style="border: 1px solid black; text-align: center;">{{ $row['regimen_laboral'] }}</td>

                {{-- Total --}}
                <td style="border: 1px solid black; text-align: center;">{{ $row['horas_totales'] }}</td>

                {{-- Días --}}
                @foreach($row['dias'] as $dia)
                    <td style="border: 1px solid black; text-align: center;">
                        {{ $dia['codigo'] }}

                        {{-- {{ $dia['codigo'] }}
                        <small>({{ $dia['horas'] }})</small> --}}
                    </td>
                @endforeach

                {{-- Horas por turno --}}
                @foreach($row['horas_por_turno'] as $horas)
                    <td style="border: 1px solid black; text-align: center;">{{ $horas }}</td>
                @endforeach

            </tr>
        @endforeach
        <tr style="background-color: #e7e6e6; border: 1px solid black; font-weight: bold; text-align: center;">
            <td colspan="2" style="background-color: #e7e6e6; border: 1px solid black; font-weight: bold; text-align: center;"></td>
            <td colspan="2" style="background-color: #e7e6e6; border: 1px solid black; font-weight: bold; text-align: center;"> TOTAL </td>
            <td style="background-color: #e7e6e6; border: 1px solid black; font-weight: bold; text-align: center;">{{ $total_horas }}</td>
        </tr>
        <tr></tr>
        <tr>
            <td colspan="3" style="background-color: #e7e6e6; border: 1px solid black; font-weight: bold; text-align: center;">FECHA DE ELABORACIÓN:</td>
            <td colspan="2" style="border: solid 1px black; text-align: left;">{{ now()->format('d/m/Y H:i') }}</td>
        </tr>
        <tr></tr>
        {{-- ------------------------- --}}
        <tr>
            <td></td>
            <td style="text-align: center; font-weight: bold;">LEYENDA:</td>
            <td></td>
            <td></td>
            <td colspan="3" style="background-color: #e7e6e6; border: 1px solid black; font-weight: bold; text-align: center;">HORARIO</td>
            <td></td>
            <td></td>
            <td></td>
            <td colspan="6" style="text-align: center;">____________________________</td>
            <td colspan="9"></td>
            <td colspan="6" style="text-align: center;">___________________________</td>
        </tr>
        <tr>
            <td colspan="4"></td>
            <td style="background-color: #e7e6e6; border: 1px solid black; font-weight: bold; text-align: center;">INGRESO</td>
            <td style="background-color: #e7e6e6; border: 1px solid black; font-weight: bold; text-align: center;">SALIDA</td>
            <td style="background-color: #e7e6e6; border: 1px solid black; font-weight: bold; text-align: center;">H</td>
            <td colspan="3"></td>
            <td colspan="6" style="text-align: center;">Firma del Coordinador</td>
            <td colspan="9"></td>
            <td colspan="6" style="text-align: center;">Firma del Jefe de Departamento</td>
        </tr>
        <tr>
            <td></td>
            <td style="font-weight: bold; text-align: center;">M</td>
            <td>TURNO MAÑANA</td>
            <td></td>
            <td style="border: 1px solid black; text-align: center;">7:30 a.m.</td>
            <td style="border: 1px solid black; text-align: center;">17:00 PM</td>
            <td style="border: 1px solid black; text-align: center;">8h</td>
        </tr>
        <tr>
            <td></td>
            <td style="font-weight: bold; text-align: center;">T</td>
            <td>TURNO TARDE</td>
            <td></td>
            <td style="border: 1px solid black; text-align: center;">13:30 PM</td>
            <td style="border: 1px solid black; text-align: center;">19:30 PM</td>
            <td style="border: 1px solid black; text-align: center;">6h</td>
        </tr>
        <tr>
            <td></td>
            <td style="font-weight: bold; text-align: center;">N</td>
            <td>TURNO NOCHE</td>
            <td></td>
            <td style="border: 1px solid black; text-align: center;">7:30 PM</td>
            <td style="border: 1px solid black; text-align: center;">7:30 a.m</td>
            <td style="border: 1px solid black; text-align: center;">12h</td>
        </tr>
        <tr>
            <td></td>
            <td style="font-weight: bold; text-align: center;">GD</td>
            <td>GUARDIA DIURNA</td>
            <td></td>
            <td style="border: 1px solid black; text-align: center;">7:30 a.m</td>
            <td style="border: 1px solid black; text-align: center;">19:30 PM</td>
            <td style="border: 1px solid black; text-align: center;">12h</td>
        </tr>
        <tr>
            <td></td>
            <td style="font-weight: bold; text-align: center;">GN</td>
            <td>GUARDIA NOCTURANA</td>
            <td></td>
            <td style="border: 1px solid black; text-align: center;">7:30 PM</td>
            <td style="border: 1px solid black; text-align: center;">7:30 a.m</td>
            <td style="border: 1px solid black; text-align: center;">12h</td>
        </tr>
        <tr>
            <td></td>
            <td style="font-weight: bold; text-align: center;">M/T</td>
            <td>MAÑANA/TARDE</td>
            <td></td>
            <td style="border: 1px solid black; text-align: center;">7:30 a.m</td>
            <td style="border: 1px solid black; text-align: center;">19:30 PM</td>
            <td style="border: 1px solid black; text-align: center;">12h</td>
        </tr>
        <tr>
            <td></td>
            <td style="font-weight: bold; text-align: center;">D</td>
            <td>DIA</td>
            <td></td>
            <td style="border: 1px solid black; text-align: center;">7:30 a.m</td>
            <td style="border: 1px solid black; text-align: center;">19:30 PM</td>
            <td style="border: 1px solid black; text-align: center;">12h</td>
        </tr>
        <tr>
            <td></td>
            <td style="font-weight: bold; text-align: center;">V</td>
            <td>VACACIONES</td>
            <td></td>
            <td colspan="3" style="border: 1px solid black; text-align: center;">FECHA DE INICIO Y FIN</td>
            <td colspan="3"></td>
            <td colspan="6" style="text-align: center;">_____________________________</td>
            <td colspan="9"></td>
            <td colspan="6" style="text-align: center;">_____________________________</td>
        </tr>
        <tr>
            <td></td>
            <td style="font-weight: bold; text-align: center;">L</td>
            <td>LICENCIA</td>
            <td></td>
            <td colspan="3" style="border: 1px solid black; text-align: center;">FECHA DE INICIO Y FIN</td>
            <td colspan="3"></td>
            <td colspan="6" style="text-align: center;">Firma del Jefe Unidad de Personal</td>
            <td colspan="9"></td>
            <td colspan="6" style="text-align: center;">Firma del Director del Hospital</td>
        </tr>
        <tr>
            <td></td>
            <td style="font-weight: bold; text-align: center;">TD</td>
            <td>MAÑANA/TARDE</td>
            <td></td>
            <td style="border: 1px solid black; text-align: center;">7:30 a.m</td>
            <td style="border: 1px solid black; text-align: center;">19:30 PM</td>
            <td style="border: 1px solid black; text-align: center;">12h</td>
        </tr>
        <tr>
            <td></td>
            <td style="font-weight: bold; text-align: center;">TN</td>
            <td>GUARDIA NOCTURANA</td>
            <td></td>
            <td style="border: 1px solid black; text-align: center;">7:30 PM</td>
            <td style="border: 1px solid black; text-align: center;">7:30 a.m</td>
            <td style="border: 1px solid black; text-align: center;">12h</td>
        </tr>
        <tr>
            <td></td>
            <td style="font-weight: bold; text-align: center;">F</td>
            <td colspan="4"></td>
        </tr>
        <tr>
            <td></td>
            <td style="font-weight: bold; text-align: center;">TC</td>
            <td>Turno Compensatorio</td>
            <td></td>
            <td style="border: 1px solid black; text-align: center;">valencia</td>
            <td colspan="2" style="border: 1px solid black; text-align: center;">6h</td>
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
