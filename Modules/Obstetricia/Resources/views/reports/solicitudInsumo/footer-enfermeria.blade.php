
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style scoped>
        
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
            font-size: 13px; /* Reduce font size */
            background-color: #c1bcbc; /* Darker gray color */
            color: rgb(33, 33, 33); /* Optional: White text for better contrast */
        }
        .datos-generales td {
            /* font-weight: normal; */
            font-family:'Verdana', sans-serif;
            /* margin-bottom: 20px; */
            padding: 3px;
            font-size: 16px;
        }
        td.items-desc {
            font-family:'Verdana', sans-serif;
            /* text-transform: uppercase; */
            border: 1px solid rgb(90, 88, 88);
            
            /* margin-bottom: 20px; ancho del renglon*/
            padding: 8px;
            font-size: 16px;
            /* Reduce font size */
        }
        .items-desc {
            /* font-family: 'Verdana', sans-serif; */
            margin-bottom: 20px;
            font-size: 16px;
            /* text-align: left; */

            /* Reduce font size */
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

     </style>
</head>
        @php
        use Carbon\Carbon;
          $anamnesis = $reporteEnfermeria->Anamnesis;
          $empleados = $reporteEnfermeria->Empleados;
          $atencion = $reporteEnfermeria->Atencion;
            // $fechaApertura = new Carbon($reporteEnfermeria->FechaApertura);
            // $fechaNacimiento = new Carbon($atencion->paciente->FechaNacimiento);
            // $edad = $fechaNacimiento->diffInYears($fechaApertura);


            //  list($fechaApertura, $horaApertura) = explode(" ",$reporteEnfermeria->FechaApertura);
            //  list($fechaCierre, $horaCierre) = explode(" ",$reporteEnfermeria->FechaCierre);
            //  $horaApertura = substr($horaApertura, 0, 5);
            // $horaCierre = substr($horaCierre, 0, 5);
            // $filiacion = $atencion->DatosAdicionales->SisFiliacion;

        @endphp
                <table>
                    <td class="items-desc" style="height: 50px; width: 30%;" colspan="8">
                        {{ $reporteEnfermeria !== null ? ucwords(strtolower($reporteEnfermeria->Empleados->ApellidoPaterno . ' ' . $reporteEnfermeria->Empleados->ApellidoMaterno . ' ' . $reporteEnfermeria->Empleados->Nombres)) : '' }}
                    </td>
                    <td colspan="4" style="text-align: center; vertical-align: bottom;">
                        <div style="border-top: 2px solid black; width: 80%; margin: 0 auto;"></div>
                        <span style="display: block; margin-top: 5px; font-weight: bold;">FIRMA Y SELLO</span>
                    </td>
                </table>
                    <br><br><br>    
                {{-- <div class="datos-generales"><strong>FECHA DE CIERRE:</strong> {{$fechaCierre . ' ' . $horaCierre }}</div> --}}
                <hr style="border-top: 1px solid #000; margin: 90px 10;">

</body>

</html>
