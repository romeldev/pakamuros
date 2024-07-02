<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <h1 class="header">NOTAS DE ENFERMERÍA</h1>
    {{-- <h3 class="text-center">
        <strong>NOTAS DE ENFERMERÍA</strong>
    </h3> --}}
    <style scoped>
        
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
      
        .hora {
        width: 5%; /* Reducir el ancho a 5% para la hora */
        text-align: center;

        }

        /* Mantén el ancho de la columna de fecha */
        .fecha {
            width: 15%; /* Mantén un ancho más generoso para la fecha */
            text-align: center;

        }

        .long-cell {
            width: 20%; 
            height: 200px; /* Ajusta el ancho al deseado */
            text-align: left; /* Si prefieres alinear el texto a la izquierda */
        }
        body {
            font-family: 'Verdana', sans-serif;
            margin: 0;
            padding: 0;
        }
        .datos-generales {
            font-family: 'Verdana', sans-serif;
            margin-bottom: 20px;
            font-size: 16px; /* Reduce font size */
        }
        .items-nota {
            font-family:'Verdana', sans-serif;
            margin-bottom: 20px;
            font-size: 16px; /* Reduce font size */
        }
        th.datos-generales, th.items-nota {
            text-transform: uppercase;
            font-weight: bold;
            padding: 5px;
            border: 1px solid rgb(90, 88, 88);
            font-size: 12px; /* Reduce font size */
            background-color: #c1bcbc; /* Darker gray color */
            color: rgb(33, 33, 33); /* Optional: White text for better contrast */
        }
        .datos-generales td {
            font-weight: normal;
        }
        .datos-generales .row {
            display: block;
        }
        .datos-generales .row > div {
            display: inline-block;
            margin-right: 20px; /* Espacio entre elementos */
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
            padding-bottom: 100px; /* Asegura que haya espacio para el footer */
        }
    
        .datos-generales {
            margin: 0;
            padding: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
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
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }




        .items-nota {
            width: 80%; /* Establece un ancho mayor para Datos Subjetivos */
            text-align: left;
        };
        
       /*   .items-nota {
        border: none;          
        text-align: center;    
        font-size: 24px;      
        font-weight: bold;    
        padding: 0;              
        background: none;        
        margin: 0;            
      };*/
     </style>
</head>
  

    {{-- <table> --}}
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

        <body>
            <div class="datos-generales">
                <strong> DATOS GENERALES</strong>
                <br><br>
                <div class="row">
                    <div><strong>PACIENTE:</strong> {{ strtoupper($atencion->paciente->ApellidosNombres) }}</div>
                    <div><strong>EDAD:</strong> {{ strtoupper($edad) }}</div>
                    <div><strong>SEXO:</strong> {{ strtoupper($sexopaciente->sexo->Descripcion) }}</div>
                    <div><strong>N° HISTORIA CLÍNICA:</strong> {{ strtoupper($atencion->paciente->NroHistoriaClinica) }}</div>
                </div>
            </div>
        </body>

    {{-- </table> --}}
    <br>   
    <table> 
        <tr >
            <th class="datos-generales" style="text-transform: uppercase;">Fecha</th>
            <th class="datos-generales"style="text-transform: uppercase;">Hora</th>
            <th  class="items-nota" colspan="4" style="text-transform: uppercase;">S (Datos Subjetivos)</th>
        </tr>
        <tr>
            <td class="fecha">{{ $fechaApertura }}</td>
            <td  class="hora">{{ $horaApertura }}</td>
            <td  class="items-nota" colspan="4">{{$notaenfermeria->DatosSubjetivos}}</td>
        </tr>
        <tr>
            <th class="datos-generales" style="text-transform: uppercase;"></th>
            <th class="datos-generales" style="text-transform: uppercase;"></th>
            <th   class="items-nota" colspan="4" style="text-transform: uppercase;">O (Datos Objetivos)</th>
        </tr>
        <tr>
            <td class="fecha">{{ $fechaApertura }}</td>
            <td  class="hora">{{ $horaApertura }}</td>
            <td   class="items-nota" colspan="4">{{$notaenfermeria->DatosObjetivos}}</td>
        </tr>
        <tr>
            <th class="datos-generales" style="text-transform: uppercase;"></th>
            <th  class="datos-generales" style="text-transform: uppercase;"></th>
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
            <th class="datos-generales" style="text-transform: uppercase;"></th>
            <th  class="datos-generales" style="text-transform: uppercase;"></th>
            <th   class="items-nota" colspan="4" style="text-transform: uppercase;">P(Plan de Cuidados)</th>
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
            <th class="datos-generales" style="text-transform: uppercase;"></th>
            <th  class="datos-generales" style="text-transform: uppercase;"></th>
            <th   class="items-nota"colspan="4" style="text-transform: uppercase;">I (Intervenciones)</th>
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
            <th class="datos-generales"style="text-transform: uppercase;"></th>
            <th  class="datos-generales" style="text-transform: uppercase;"></th>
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

    </table>
    <br><br><br>    <br><br><br>    <br><br><br>    <br><br><br>    
    <body>
        <div class="container">
            <div class="content">
                <table>
                    <tr>
                        <th class="datos-generales" style="text-transform: uppercase;">Upss</th>
                        <th class="datos-generales" style="text-transform: uppercase;">Servicio</th>
                        <th class="datos-generales" style="text-transform: uppercase;">Nº de Cama</th>
                        <th class="datos-generales" style="text-transform: uppercase;">Tipo de seguro</th>
                        <th class="datos-generales" style="text-transform: uppercase;">Nº de seguro</th>
                        <th class="datos-generales" style="text-transform: uppercase;">Firma y sello del profesional de enfermería</th>
                    </tr>
                    <tr>
                        <td class="datos-generales" style="text-align: center;">{{ $servicios !== null ? ucwords(strtolower($servicios->descripcion)) : '' }}</td>
                        <td class="datos-generales" style="text-align: center;">{{ $ups !== null ? ucwords(strtolower($ups->descripcion)) : '' }}</td>
                        <td class="datos-generales" style="text-align: center;"></td>
                        <td class="datos-generales" style="text-align: center;">{{ $tiposeguro !== null ? ucwords(strtolower($tiposeguro->descripcion)) : '' }}</td>
                        <td class="datos-generales" style="text-align: center;">{{ $numeroseguro !== null ? ucwords(strtolower($numeroseguro->DocumentoNumero)) : '' }}</td>
                        <td class="long-cell" style="text-align: center; vertical-align: bottom;">
                            {{ $notaenfermeria !== null ? ucwords(strtolower($notaenfermeria->ApellidoPaterno . ' ' . $notaenfermeria->ApellidoMaterno . ' ' . $notaenfermeria->Nombres)) : '' }}
                        </td>
                    </tr>
                </table>
            </div>
            <div class="footer">
                <div class="datos-generales"><strong>FECHA CIERRE:</strong> {{$fechaCierre}}</div>
                <div class="datos-generales"><strong>HORA CIERRE:</strong> {{$horaCierre}}</div>
            </div>
        </div>
    </body>


</body>
{{-- <br><br><br><br> 
<div class="datos-generales" style="text-align: right;"><strong>FECHA CIERRE:</strong> {{$fechaCierre}}</div>
<div  class="datos-generales" style="text-align: right;"><strong>HORA CIERRE:</strong> {{$horaCierre}}</div> --}}
</html>
