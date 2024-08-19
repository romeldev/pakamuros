<!DOCTYPE html>
<html lang="es">
    @php
    $consentimientos = \Modules\Common\Models\Consentimiento::with(['paciente', 'empleado'])->where('id', $iddatos)->get(); // Obtener todos los consentimientos con las relaciones de paciente y empleado cargadas
@endphp

@foreach ($consentimientos as $consentimiento)
    @php
        $observaciones = $consentimiento->observaciones;
        $fechaRegistro = $consentimiento->fecha_registro;
        $paciente = $consentimiento->paciente;
        $nombresPaciente = $paciente ? $paciente->nombres : null;
        $apellidosPaciente = $paciente ? $paciente->ApellidosNombres : null;
        $dni = $paciente ? $paciente->NroDocumento : null;
        $direccion = $paciente ? $paciente->DireccionDomicilio : null;
        $edad = $paciente ? $paciente->Edad : null;
        $empleado = $consentimiento->empleado;
        $apellidosEmpleado = $empleado ? $empleado->ApellidosNombres : null;
        $testigoid = $consentimiento->testigo_id;
        $dniE = $empleado ? $empleado->DNI : null;
        $HistoriaClinica = $paciente ? $paciente->NroHistoriaClinica : null;

        // Obtener los IDs de testigos asociados al consentimiento actual
        $testigosIds = [];

        // Obtener el campo testigo_id del consentimiento actual
        $testigosJson = $consentimiento->testigo_id;

        // Verificar si el campo testigo_id no está vacío
        if (!empty($testigosJson)) {
            // Decodificar el JSON para obtener los IDs de testigos
            $testigoIds = json_decode($testigosJson);

            // Verificar si la decodificación fue exitosa y tenemos IDs de testigos
            if ($testigoIds !== null) {
                // Convertir los IDs a enteros y asignarlos a $testigosIds
                $testigosIds = array_map('intval', $testigoIds);
            }
        }

        // Verificar si la lista de IDs de testigos no está vacía
        if (!empty($testigosIds)) {
            // Obtener los datos de cada testigo asociado al consentimiento actual por su ID
            $testigos = \Modules\Common\Models\Testigo::whereIn('id', $testigosIds)->get();
        } else {
            // Si no hay IDs de testigos asociados al consentimiento, asignar un array vacío a $testigos
            $testigos = [];
        }
    
    @endphp


@endforeach


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type"
        content="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>KARDEX</title>
</head>
<link href="{{ mix('css/style_pdf_print.css') }}" rel="stylesheet">

<body>
    <header>
        <table width="100%">
            <tr>
                <td class="text-center">
                    <strong class="font-size-16" ><span class="underline-thick "  >CONSENTIMIENTO INFORMADO </span></strong>
                    <br>
                    <br>
                    <br>
                </td>
                </tr>
                    <tr>
                        <td class="text-center" style="text-align: justify;">
                    <span class="font-size-14">
<<<<<<< HEAD
                        Yo, <strong class="font-size-13">{{$apellidosPaciente}}</strong>, de <strong class="font-size-13">{{$edad}}</strong> años de edad, en calidad de padre/madre/tutor y/o usuario:__________________, con domicilio en: <strong class="font-size-13">{{$direccion}}</strong>, identificado(a) con DNI: <strong class="font-size-13">{{$dni}}</strong>, declaro voluntariamente mi consentimiento para recibir atención especializada e integral por los profesionales del Hospital Regional de Jaen, luego de haber sido informado por MC/Lic: <strong class="font-size-13">{{$apellidosEmpleado}}</strong> de forma comprensible acerca del sistema de atención (médico, enfermera, psicóloga, trabajo social, rehabilitación psicosocial), contestando mis dudas sobre la información recibida; por lo que me comprometo a cumplir puntualmente a todas las citas que se me programen, dando fe de lo antes mencionado firma en conformidad.
=======
                        Yo, <strong class="font-size-13">{{$apellidosPaciente}}</strong>, de <strong class="font-size-13">{{$edad}}</strong> años de edad, en calidad de padre/madre/tutor y/o usuario: __________________, con domicilio en: <strong class="font-size-13">{{$direccion}}</strong>, identificado(a) con DNI: <strong class="font-size-13">{{$dni}}</strong>, declaro voluntariamente mi consentimiento para recibir atención especializada e integral por los profesionales del Hospital Regional de Jaen, luego de haber sido informado por MC/Lic: <strong class="font-size-13">{{$apellidosEmpleado}}</strong> de forma comprensible acerca del sistema de atención (médico, enfermera, psicóloga, trabajo social, rehabilitación psicosocial), contestando mis dudas sobre la información recibida; por lo que me comprometo a cumplir puntualmente a todas las citas que se me programen, dando fe de lo antes mencionado firma en conformidad.
>>>>>>> 16d0d7238982a2e4ce9c68554dda63569b5e8008
                    </span>
                    <br>
                    <br>
                </td>
            </tr>
        </table>
    </header>
    <br>
    <br>
    <body>
      
                <strong class="font-size-12"><span >DATOS PACIENTE</span></strong>
                <br>
                <br>
                <table width="100%" border="1">
                    <thead>
                        <tr>
                            <th width="54%">Nombres y Apellidos</th>
                            <th width="10%">DNI</th>
                            <th width="10%">HISTORIA CLINICA</th>
                        </tr>
                    </thead>
                    <tbody> 
                        <tr>
                            <td class="border-bottom text-center" width="50%">{{capitalize($apellidosPaciente)}}</td>
                            <td class="border-bottom text-center" width="10%">{{$dni}}</td>
                            <td class="border-bottom text-center" width="8%">{{$HistoriaClinica}}</td>
                        </tr>
                    </tbody>
                </table>
            <br>
            <br>
            <strong class="font-size-12"><span >DATOS TESTIGO(S)</span></strong>
            <br>
            <br>
            <table width="100%" border="1">
                <thead>
                    <tr>
                        <th width="54%">Nombres y Apellidos</th>
                        <th width="10%">DNI</th>
                    </tr>
                </thead>
                <tbody>
                    @if (!empty($testigos))
                        @foreach ($testigos as $testigo)
                            <tr>
                                <td  class="border-bottom text-center" width="50%">{{capitalize($testigo->Nombres)}} {{capitalize($testigo->ApellidoMaterno)}} {{capitalize($testigo->ApellidoPaterno)}}</td>
                                <td class="border-bottom text-center" width="10%">{{$testigo->DNI}}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="2">No hay testigos disponibles.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        <br>
        <br>
        <strong class="font-size-12"><span >DATOS DEL PROFESIONAL QUE INFORMA Y TOMA EL CONSENTIMIENTO</span></strong>
        <br>
        <br>
    <table width="100%" border="1" >
        <thead>
            <tr>
                <th width="54%">Nombres y Apellidos</th>
                <th width="10%">DNI</th>
            </tr>
            </thead>
         <tbody>  
                <tr>
                    <td class="border-bottom text-center" width="50%">{{capitalize($apellidosEmpleado)}}</td>
                    <td class="border-bottom text-center" width="8%">{{$dniE}}</td>
                   
                </tr>
            </tbody>   

<<<<<<< HEAD
=======
   
      

>>>>>>> 16d0d7238982a2e4ce9c68554dda63569b5e8008
    </table>
    <br>
    <br>
        {{-- @endforeach --}}
        <strong class="font-size-12"><span >OBSERVACIONES:</strong>  <br> <br>{{$observaciones}}</span>
        <br> 
        <br>

        {{-- <strong class="font-size-12"><span >FECHA DE REGISTRO:  {{$fechaRegistro}}</span></strong> --}}
        <head>
            <meta charset="UTF-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            {{-- <title>PDF con fecha de registro</title> --}}
      
        </head>
        <body>
            <div class="footer">
                <strong class="date">FECHA DE REGISTRO: {{$fechaRegistro}}</strong>
            </div>
        </body>

<<<<<<< HEAD
=======
        
>>>>>>> 16d0d7238982a2e4ce9c68554dda63569b5e8008
    </body>

 
   
</style>

<style>
    .underline-thick {
        border-bottom: 3px solid; /* Puedes ajustar el grosor cambiando el valor 3px */
        padding-bottom: 2px; /* Espacio entre el texto y el subrayado, ajusta según necesites */
        display: inline; /* Asegura que el subrayado solo abarque el texto y no toda la línea */
    }
    <style>
.font-size-14 {
    font-size: 14px;
    text-align: justify;
        display: block;
        width: 80%; /* Ajusta el ancho del contenedor según tus necesidades */
        margin: 0 auto; /* Centra el contenedor */
}

</style>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        position: relative;
    }
    .footer {
        position: absolute;
        bottom: 20px; /* Ajusta la distancia desde el borde inferior según sea necesario */
        right: 20px; /* Ajusta la distancia desde el borde derecho según sea necesario */
    }
    .date {
        font-size: 12px;
    }
</style>
