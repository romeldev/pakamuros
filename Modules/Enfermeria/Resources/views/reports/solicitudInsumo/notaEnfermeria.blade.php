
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
            $fechaApertura = new Carbon($notaenfermeria->FechaApertura);
            $fechaNacimiento = new Carbon($atencion->paciente->FechaNacimiento);
            $edad = $fechaNacimiento->diffInYears($fechaApertura);


             list($fechaApertura, $horaApertura) = explode(" ",$notaenfermeria->FechaApertura);
             list($fechaCierre, $horaCierre) = explode(" ",$notaenfermeria->FechaCierre);
             $horaApertura = substr($horaApertura, 0, 5);
            $horaCierre = substr($horaCierre, 0, 5);
        @endphp

    {{-- <br><br><br>     --}}
    {{-- <body> --}}
      
          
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
                        <td class="items-desc"  >{{ $servicios !== null ? ucwords(strtolower($servicios->descripcion)) : '' }}</td>
                        <td class="items-desc" >{{ $ups !== null ? ucwords(strtolower($ups->descripcion)) : '' }}</td>
                        <td class="items-desc" ></td>
                        <td class="items-desc" >{{ $tiposeguro !== null ? ucwords(strtolower($tiposeguro->descripcion)) : '' }}</td>
                        <td class="items-desc" >{{ $numeroseguro !== null ? ucwords(strtolower($numeroseguro->DocumentoNumero)) : '' }}</td>
                        <td class="items-desc"  >
                            {{ $notaenfermeria !== null ? ucwords(strtolower($notaenfermeria->ApellidoPaterno . ' ' . $notaenfermeria->ApellidoMaterno . ' ' . $notaenfermeria->Nombres)) : '' }}
                        </td>
                    </tr>
                </table>
                    <br><br><br>    

                
                {{-- <div class="datos-generales"><strong>FECHA Y HORA DE CIERRE:</strong> {{$fechaCierre}}{{$horaCierre}}</div> --}}
                <div class="datos-generales"><strong>FECHA DE CIERRE:</strong> {{$fechaCierre . ' ' . $horaCierre }}</div>
                {{-- <div class="datos-generales"><strong>FIRMA Y SELLO:</strong> </div> --}}


                {{-- <div class="datos-generales"><strong>HORA CIERRE:</strong> {{$horaCierre}}</div> --}}
                <hr style="border-top: 1px solid #000; margin: 90px 10;">

             
       
        
    {{-- </body> --}}


</body>


</html>
