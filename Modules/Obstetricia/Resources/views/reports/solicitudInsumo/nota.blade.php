<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <h1 class="header">NOTAS DE OBSTETRICIA</h1>
    <style scoped>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th,
        td {
            border: 1px solid black;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
        }
        .header {
            text-align: center;
            font-weight: bold;
        }
        .items-title {
            font-weight: bold;
        }
        .items-foter {
            width: 10%;
            /* Establece un ancho menor para Fecha y Hora */
            text-align: center;
        }
        .long-cell {
            width: 20%;
            height: 200px;
            /* Ajusta el ancho al deseado */
            text-align: left;
            /* Si prefieres alinear el texto a la izquierda */
        }
        body {
            font-family: 'Verdana', sans-serif;
            margin: 0;
            padding: 0;
        }
        .datos-generales {
            font-family: 'Verdana', sans-serif;
            margin-bottom: 20px;
            font-size: 16px;
            /* Reduce font size */
        }
        th.datos-generales,
      
        .datos-generales td {
            font-weight: normal;
            background-color: #c1bcbc;
        }

        .datos-generales .row {
            display: block;
        }
        .datos-generales .row>div {
            display: inline-block;
            margin-right: 20px;
            /* Espacio entre elementos */
            vertical-align: top;
        }
        .datos-generales strong {
            font-weight: bold;
        }
        .datos-generales div {
            margin-bottom: 5px;
        }
        .container {
            position: absolute;
            width: 100%;
        }
        .content {
            padding-bottom: 100px;
            /* Asegura que haya espacio para el footer */
        }
        .datos-generales {
            margin: 0;
            padding: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th,
        td {
            border: 1px solid black;
            padding: 8px;
        }
        body {
            display: flex;
            flex-direction: column;
            height: 100vh;
            margin: 0;
        }
        .container {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .content {
            flex: 1;
        }
        .footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            text-align: right;
        }
        .datos-generales {
            margin: 0;
            padding: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }
        th,
        td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
  
        .items-desc {
            margin-bottom: 20px;
            font-size: 16px;
            text-align: left;
            text-transform: uppercase;

            /* Reduce font size */
        }
        th.items-desc {
            text-transform: uppercase;
            padding: 3px;
            font-size: 13px;
            background-color: #ffffff;
            
        }
        td.items-desc {
            font-family:'Verdana', sans-serif;
            border: 1px solid rgb(90, 88, 88);
            background-color: #ffffff;
            padding: 3px;
            font-size: 14px;
            
        }
        .hora {
            width: 5%;
            /* Reducir el ancho a 5% para la hora */
            text-align: center;
        }
        td.hora {
            /* text-transform: uppercase; */
            font-family:'Verdana', sans-serif;
            padding: 3px;
            border: 1px solid rgb(90, 88, 88);
            font-size: 14px;
        }
        th.hora {
            text-transform: uppercase;
            padding: 3px;
            border: 1px solid rgb(90, 88, 88);
            font-size: 14px;
            background-color: #c1bcbc;
        }
        /* Mantén el ancho de la columna de fecha */
        .fecha {
            width: 15%;
            font-family: 'Verdana', sans-serif;
            /* Mantén un ancho más generoso para la fecha */
            text-align: center;

        }
        td.fecha {
            /* text-transform: uppercase; */
            font-family:'Verdana', sans-serif;
            padding: 3px;
            font-size: 14px;
        }
        th.fecha {
            text-transform: uppercase;
            padding: 3px;
            font-size: 14px;
            background-color: #c1bcbc;
        }
        .items-nota {            
            font-family: 'Verdana', sans-serif;
            margin-bottom: 20px;
            font-size: 16px;
            /* Reduce font size */
        }
        th.items-nota {
            text-transform: uppercase;
            /* font-weight: bold; */
            padding: 5px;
            /* border: 1px solid rgb(90, 88, 88); */
            font-size: 12px;
            /* Reduce font size */
            background-color: #c1bcbc;
        }
        .items-nota {
            width: 80%;
            text-align: left;
        };

    </style>
</head>

@php
    use Carbon\Carbon;
    $fechaApertura = new Carbon($notaenfermeria->FechaApertura);
    $fechaNacimiento = new Carbon($atencion->paciente->FechaNacimiento);
    $edad = $fechaNacimiento->diffInYears($fechaApertura);

    [$fechaApertura, $horaApertura] = explode(' ', $notaenfermeria->FechaApertura);
    [$fechaCierre, $horaCierre] = explode(' ', $notaenfermeria->FechaCierre);
    $horaApertura = substr($horaApertura, 0, 5);
    $horaCierre = substr($horaCierre, 0, 5);
    $filiacion = $atencion->DatosAdicionales->SisFiliacion;


@endphp

<table>
    <tr>
        <th class="datos-generales" colspan="4">APELLIDO PATERNO</th>
        <th class="datos-generales" colspan="2">APELLIDO MATERNO</th>
        <th class="datos-generales" colspan="4" >NOMBRES(S)</th>
        <th class="datos-generales" >EDAD</th>
        <th class="datos-generales" >SEXO</th>
    </tr>
    <tr>
        <td class="items-desc" style="text-align: center;" colspan="4" >{{ strtoupper($atencion->paciente->ApellidoPaterno) }}</td>
        <td class="items-desc" style="text-align: center;" colspan="2" >{{ strtoupper($atencion->paciente->ApellidoMaterno) }}</td>
        <td class="items-desc"  style="text-align: center;" colspan="4">{{ strtoupper($atencion->paciente->Nombres) }}</td>
        <td class="items-desc"  style="text-align: center;" >{{ strtoupper($edad) }}</td>
        <td class="items-desc" style="text-align: center;" >{{ strtoupper($sexopaciente->sexo->Descripcion) }}</td>
    
    </tr>
    <tr>
        <th class="datos-generales "  colspan="3">N° ATENCIÓN</th>
        <th class="datos-generales "  colspan="1" >UPSS</th>
        <th class="datos-generales" >SERVICIO</th>
        <th class="datos-generales" colspan="2">CAMA N°</th>
        <th class="datos-generales" colspan="4">TiPO DE SEGURO</th>
        <th class="datos-generales" >Nº DE SEGURO</th>
    </tr>
    <tr>
        <td class="items-desc" style="text-align: center;" colspan="3">{{ strtoupper($atencion->IdAtencion) }}</td>
        <td class="items-desc" style="text-align: center;" colspan="1" >{{ $servicios !== null ? ucwords(strtolower($servicios->descripcion)) : '' }}</td>
        <td class="items-desc"  style="text-align: center;">{{ $ups !== null ? ucwords(strtolower($ups->Nombre)) : '' }}</td>
        <td class="items-desc"  style="text-align: center;"colspan="2"> {{ $tiposeguro !== null ? ucwords(strtolower($tiposeguro->Codigo)) : '' }}</td>
        <td class="items-desc"  style="text-align: center;"colspan="4">{{ $tiposeguro !== null ? ucwords(strtolower($tiposeguro->descripcion)) : '' }}</td>
        <td class="items-desc" style="text-align: center;"  >{{ $filiacion->CodigoAsegurado }}</td>
    </tr>

</table>


<br>
<table>
    <tr>
        <th class="datos-generales">FECHA</th>
        <th class="datos-generales">HORA</th>
        <th class="datos-generales"colspan="4" ></th>
    </tr>
    <tr>
        <th class="items-desc" ></th>
        <th class="items-desc"></th>
        <th class="items-desc" colspan="4" >S (DATOS SUBJETIVOS)</th>
    </tr>
    <tr>
        
        <td class="fecha">{{ $fechaApertura }}</td>
        <td class="hora">{{ $horaApertura }}</td>
        <td  class="items-desc" colspan="4">{{ $notaenfermeria->DatosSubjetivos }}</td>
    </tr>
    <tr>
        <th class="items-desc" ></th>
        <th class="items-desc" ></th>
        <th class="items-desc" colspan="4" >O (DATOS OBJETIVOS)</th>
    </tr>
    <tr>
        <td class="fecha">{{ $fechaApertura }}</td>
        <td class="hora">{{ $horaApertura }}</td>
        <td class="items-desc" colspan="4">{{ $notaenfermeria->DatosObjetivos }}</td>
    </tr>
    <tr>
        <th class="items-desc" ></th>
        <th class="items-desc" ></th>
        <th class="items-desc" colspan="4" >A (ANÁLISIS - DIAGNÓSTICOS DE
            OBSTETRICIA)</th>
    </tr>

    @foreach ($notaenfermeria->notasDiagnosticos as $item)
        @php
            [$fechaRegistro, $horaRegistro] = explode(' ', $item->FechaRegistro);
        @endphp

        <tr>
            <td class="fecha">-</td>
            <td class="hora">-</td>
            <td class="items-desc" colspan="4">{{ $loop->iteration }}.- {{ $item->Descripcion }}</td>
        </tr>
    @endforeach
    <tr>
        <th class="items-desc" ></th>
        <th class="items-desc" ></th>
        <th class="items-desc" colspan="4" >P (PLAN DE CUIDADOS)</th>
    </tr>
    @foreach ($notaenfermeria->notasPlanes as $item)
        @php
            [$fechaRegistro, $horaRegistro] = explode(' ', $item->FechaRegistro);
        @endphp

        <tr>
            <td class="fecha">-</td>
            <td class="hora">-</td>
            <td class="items-desc" colspan="4">{{ $loop->iteration }}.- {{ $item->Descripcion }}</td>
        </tr>
    @endforeach

    @php
    // Ordenar las intervenciones por FechaRegistro y HoraRegistro
    $intervencionesOrdenadas = $notaenfermeria->notasIntervencion->sortBy(function($item) {
        return strtotime($item->FechaRegistro);
    });
    @endphp
    <tr>
        <th class="items-desc" ></th>
        <th class="items-desc" ></th>
        <th class="items-desc"colspan="4" >I (INTERVENCIONES)</th>
    </tr>
    {{-- @foreach ($notaenfermeria->notasIntervencion as $item) --}}
    @foreach ($intervencionesOrdenadas as $item)
        @php
            [$fechaRegistro, $horaRegistro] = explode(' ', $item->FechaRegistro);
            $horaRegistro = substr($horaRegistro, 0, 5);
        @endphp

        <tr>
            <td class="fecha">{{ $fechaRegistro }}</td>
            <td class="hora">{{ $horaRegistro }}</td>
            <td class="items-desc" colspan="4">{{ $loop->iteration }}.- {{ $item->Descripcion }}</td>
        </tr>
    @endforeach
        @php
        // Ordenar las intervenciones por FechaRegistro y HoraRegistro
        $intervencionesOrdenadas = $notaenfermeria->notasEvaluacion->sortBy(function($item) {
            return strtotime($item->FechaRegistro);
        });
    @endphp
    <tr>
        <th class="items-desc"></th>
        <th class="items-desc" ></th>
        <th class="items-desc" colspan="4" >E (EVALUACIÓN DE LAS INTERVENCIONES
            EJECUTADAS)</th>
    </tr>
    {{-- @foreach ($notaenfermeria->notasEvaluacion as $item) --}}
    @foreach ($intervencionesOrdenadas as $item)
        @php
            [$fechaRegistro, $horaRegistro] = explode(' ', $item->FechaRegistro);
            $horaRegistro = substr($horaRegistro, 0, 5);
        @endphp
        <tr>
            <td class="fecha">{{ $fechaRegistro }}</td>
            <td class="hora">{{ $horaRegistro }}</td>
            <td class="items-desc" colspan="4">{{ $loop->iteration }}.- {{ $item->Descripcion }}</td>
        </tr>
    @endforeach
</table>
</body>
</html>
