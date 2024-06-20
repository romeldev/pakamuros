<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <h1 class="header">Notas de Enfermería</h1>
    <style scoped>
         body {
            font-size: 18px; /* Ajusta esto según tus necesidades */
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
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
         width: 10%;  /* Establece un ancho menor para Fecha y Hora */
        text-align: center;
        }
        .fecha, .hora {
        width: 20%;  /* Establece un ancho menor para Fecha y Hora */
        text-align: center;
        }
        .items-nota {
            width: 80%; /* Establece un ancho mayor para Datos Subjetivos */
            text-align: left;
        };
        .items-nota {
    border: none;            /* Quita los bordes */
    text-align: center;      /* Centra el texto */
    font-size: 24px;         /* Tamaño de fuente más grande */
    font-weight: bold;       /* Hace el texto en negrita */
    padding: 0;              /* Elimina el padding */
    background: none;        /* Quita el fondo */
    margin: 0;               /* Elimina el margen */
};
    </style>
</head>

    <table>
        {{-- <tr>
            <th colspan="8"class="items-not" >Hoja de Enfermería</th>
        </tr> --}}

        @php
        use Carbon\Carbon;
            $fechaApertura = new Carbon($notaenfermeria->FechaApertura);
            $fechaNacimiento = new Carbon($atencion->paciente->FechaNacimiento);
            $edad = $fechaNacimiento->diffInYears($fechaApertura);


             list($fechaApertura, $horaApertura) = explode(" ",$notaenfermeria->FechaApertura);
             list($fechaCierre, $horaCierre) = explode(" ",$notaenfermeria->FechaCierre);
             $horaApertura = substr($horaApertura, 0, 5);
            $horaCierre = substr($horaCierre, 0, 5);
        @endphp


        {{-- <tr>
            <th>Apellido Paterno</th>
            <th>Apellido Materno</th>
            <th>Nombre(s)</th>
            <th>Edad</th>
            <th>Sexo (M-F)</th>
            <th>Nº HISTORIA CLÍNICA</th>
        </tr> --}}
        <tr>
            <th style="text-transform: uppercase;">Apellido Paterno</th>
            <th style="text-transform: uppercase;">Apellido Materno</th>
            <th style="text-transform: uppercase;">Nombre(s)</th>
            <th style="text-transform: uppercase;">Edad</th>
            <th style="text-transform: uppercase;">Sexo (M-F)</th>
            <th style="text-transform: uppercase;">Nº HISTORIA CLÍNICA</th>
        </tr>
        <tr>
            <td class="fecha">{{capitalize($atencion->paciente->ApellidoPaterno)}}</td>
            <td class="fecha">{{capitalize($atencion->paciente->ApellidoMaterno)}}</td>
            <td class="fecha">{{capitalize($atencion->paciente->PrimerNombre)}} {{capitalize($atencion->paciente->SegundoNombre)}} {{capitalize($atencion->paciente->TercerNombre)}}</td>
            
            
            {{-- <td class="fecha">{{$atencion->paciente->Edad}} - {{$notaenfermeria->FechaApertura}}-{{$atencion->paciente->FechaNacimiento}}</td> --}}
            
            <td class="fecha">{{$edad}}</td>

            <td class="fecha">{{$sexopaciente->sexo->Descripcion}}</td>
            <td class="fecha">{{$atencion->paciente->NroHistoriaClinica}}</td>
        </tr>
        <tr>
            <th class="fecha items-title" style="text-transform: uppercase;">Fecha</th>
            <th class="hora items-title" style="text-transform: uppercase;">Hora</th>
            <th class="items-nota" colspan="4" style="text-transform: uppercase;">S (Datos Subjetivos)</th>
        </tr>
        <tr>
            <td class="fecha">{{ $fechaApertura }}</td>
            <td  class="hora">{{ $horaApertura }}</td>
            <td  class="items-nota" colspan="4">{{$notaenfermeria->DatosSubjetivos}}</td>
        </tr>
        <tr>
            <th class="fecha items-title" style="text-transform: uppercase;">Fecha</th>
            <th  class="hora items-title" style="text-transform: uppercase;">Hora</th>
            <th  class="items-nota" colspan="4" style="text-transform: uppercase;">O (Datos Objetivos)</th>
        </tr>
        <tr>
            <td class="fecha">{{ $fechaApertura }}</td>
            <td  class="hora">{{ $horaApertura }}</td>
            <td   class="items-nota" colspan="4">{{$notaenfermeria->DatosObjetivos}}</td>
        </tr>
        <tr>
            <th class="fecha items-title" style="text-transform: uppercase;">Fecha</th>
            <th  class="hora items-title" style="text-transform: uppercase;">Hora</th>
            <th  class="items-nota" colspan="4" style="text-transform: uppercase;">A (Análisis - Diagnósticos de Enfermería)</th>
        </tr>
 
        @foreach ($notaenfermeria->notasDiagnosticos as $item)

            @php
            list($fechaRegistro, $horaRegistro) = explode(" ",$item->FechaRegistro);
            @endphp

        <tr>
            {{-- <td class="fecha">{{$fechaRegistro}}</td>
            <td  class="hora">{{$horaRegistro}}</td> --}}
            <td class="fecha">-</td>
            <td  class="hora">-</td>    
            <td   class="items-nota" colspan="4">{{$loop->iteration}}.- {{$item->Descripcion}}</td>
        </tr>
        @endforeach
        
        
        <tr>
            <th class="fecha items-title" style="text-transform: uppercase;">Fecha</th>
            <th  class="hora items-title" style="text-transform: uppercase;">Hora</th>
            <th  class="items-nota" colspan="4" style="text-transform: uppercase;">P(Plan de Cuidados)</th>
        </tr>
        @foreach ($notaenfermeria->notasPlanes as $item)

        @php
        list($fechaRegistro, $horaRegistro) = explode(" ",$item->FechaRegistro);
        @endphp

        <tr>
            {{-- <td class="fecha">{{$fechaRegistro}}</td>
            <td  class="hora">{{$horaRegistro}}</td> --}}
            <td class="fecha">-</td>
            <td  class="hora">-</td>
            <td   class="items-nota" colspan="4">{{$loop->iteration}}.- {{$item->Descripcion}}</td>
        </tr>
        @endforeach

        <tr>
            <th class="fecha items-title" style="text-transform: uppercase;">Fecha</th>
            <th  class="hora items-title" style="text-transform: uppercase;">Hora</th>
            <th  class="items-nota" colspan="4" style="text-transform: uppercase;">I (Intervenciones)</th>
        </tr>
        @foreach ($notaenfermeria->notasIntervencion as $item)

        @php
        list($fechaRegistro, $horaRegistro) = explode(" ",$item->FechaRegistro);
        $horaRegistro = substr($horaRegistro, 0, 5);
        @endphp

        <tr>
            <td class="fecha">{{$fechaRegistro}}</td>
            <td  class="hora">{{$horaRegistro}}</td>
            <td   class="items-nota" colspan="4">{{$loop->iteration}}.- {{$item->Descripcion}}</td>
        </tr>
        @endforeach
        <tr>
            <th class="fecha items-title" style="text-transform: uppercase;">Fecha</th>
            <th  class="hora items-title" style="text-transform: uppercase;">Hora</th>
            <th  class="items-nota" colspan="4" style="text-transform: uppercase;">E (Evaluación de las intervenciones ejecutadas)</th>
        </tr>
        @foreach ($notaenfermeria->notasEvaluacion as $item)

        @php
        list($fechaRegistro, $horaRegistro) = explode(" ",$item->FechaRegistro);
        $horaRegistro = substr($horaRegistro, 0, 5);
        @endphp

        <tr>
            <td class="fecha">{{$fechaRegistro}}</td>
            <td  class="hora">{{$horaRegistro}}</td>
            <td   class="items-nota" colspan="4">{{$loop->iteration}}.- {{$item->Descripcion}}</td>
        </tr>
        @endforeach
     





        <tr>
            <th class="items-foter items-title" style="text-transform: uppercase;" >Upss</th>
            <th style="text-transform: uppercase;">Servicio </th>
            <th class="fecha"  style="text-transform: uppercase;">Nº de Cama</th>
            <th style="text-transform: uppercase;" >Tipo de seguro</th>
            <th style="text-transform: uppercase;">Nº de seguro</th>
            <th style="text-transform: uppercase;">Firma y sello del profesional de enfermeria</th>
        </tr>
        <tr>
            <td></td>
            <td  class="fecha">{{   $ups !== null ?   ucwords(strtolower($ups->descripcion)) : '' }} </td>
            <td></td>
            <td  class="fecha">{{   $atencionEstancia !== null ?   ucwords(strtolower($atencionEstancia->Codigo)) : '' }} </td>
            <td  class="fecha">{{   $atencionEstancia !== null ?   ucwords(strtolower($atencionEstancia->Nombre)) : '' }} </td>

            <td class="fecha">
                {{ $notaenfermeria !== null ? ucwords(strtolower($notaenfermeria->ApellidoPaterno . ' ' . $notaenfermeria->ApellidoMaterno . ' ' . $notaenfermeria->Nombres)) : '' }}
            </td>
            
        </tr>
        {{-- <tr>
            <td colspan="6" style="text-align: center;">
                <button onclick="window.open('/enfermeria/nota/pdf/{{$id}}', '_blank');">Abrir Reporte</button>
            </td>
        </tr> --}}
    </table>

</body>
</html>
