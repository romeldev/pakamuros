<!DOCTYPE html>
<html lang="es">
    @php
    // $notas = \Modules\Enfermeria\Models\NotaEnfermeria::get(); // Obtener todos los consentimientos con las relaciones de paciente y empleado cargadas
    $notas = NotaEnfermeria::with(['DatosSubjetivos', 'DatosObjetivos', 'paciente', 'empleado'])->get(); 
@endphp

@foreach ($notas as $nota)
    @php
        $DatosSubjetivos = $nota->DatosSubjetivos;
        $DatosObjetivos = $nota->DatosObjetivos;
      
    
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
    {{-- <header>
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
                        Yo, <strong class="font-size-13">{{$apellidosPaciente}}</strong>, de <strong class="font-size-13">{{$edad}}</strong> años de edad, en calidad de padre/madre/tutor y/o usuario: __________________, con domicilio en: <strong class="font-size-13">{{$direccion}}</strong>, identificado(a) con DNI: <strong class="font-size-13">{{$dni}}</strong>, declaro voluntariamente mi consentimiento para recibir atención especializada e integral por los profesionales del Hospital Regional de Jaen, luego de haber sido informado por MC/Lic: <strong class="font-size-13">{{$apellidosEmpleado}}</strong> de forma comprensible acerca del sistema de atención (médico, enfermera, psicóloga, trabajo social, rehabilitación psicosocial), contestando mis dudas sobre la información recibida; por lo que me comprometo a cumplir puntualmente a todas las citas que se me programen, dando fe de lo antes mencionado firma en conformidad.
                    </span>
                    <br>
                    <br>
                </td>
            </tr>
        </table>
    </header> --}}
    <br>
    <br>
    <body>
      
                <strong class="font-size-12"><span >DATOS PACIENTE</span></strong>
                <br>
                <br>
                <table width="100%" border="1">
                    <thead>
                        <tr>
                            <th width="10%">FECHA</th>
                            <th width="10%">HORA</th>
                            <th width="54%"></th>
                        </tr>
                    </thead>
                    <tbody> 
                        <tr>
                            <td class="border-bottom text-center" width="10%"></td>
                            <td class="border-bottom text-center" width="10%"></td>
                            <td class="border-bottom text-center" width="54%">{{$DatosSubjetivos}}</td>
                        </tr>
                    </tbody>
                </table>
            <br>
            <br>
            <strong class="font-size-12"><span >DATOS TESTIGO(S)</span></strong>
            <br>
            <br>
            {{-- <table width="100%" border="1">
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
            </table> --}}
        <br>
        <br>
        <strong class="font-size-12"><span >DATOS DEL PROFESIONAL QUE INFORMA Y TOMA EL CONSENTIMIENTO</span></strong>
        <br>
        <br>
    {{-- <table width="100%" border="1" >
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

    </table> --}}
    <br>
    <br>
        {{-- @endforeach --}}
        {{-- <strong class="font-size-12"><span >OBSERVACIONES:</strong>  <br> <br>{{$observaciones}}</span> --}}
        <br> 
        <br>

        {{-- <strong class="font-size-12"><span >FECHA DE REGISTRO:  {{$fechaRegistro}}</span></strong> --}}
        <head>
            <meta charset="UTF-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            {{-- <title>PDF con fecha de registro</title> --}}
      
        </head>
        {{-- <body>
            <div class="footer">
                <strong class="date">FECHA DE REGISTRO: {{$fechaRegistro}}</strong>
            </div>
        </body> --}}

        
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
