<!DOCTYPE html>
<html lang="es">
  

<head>
    <meta charset="UTF-8">
    <title>CONSENTIMIENTO DE INFORMACION GENERAL</title>
    <style scoped>
        body {
            font-family: Arial, sans-serif;
            font-size: 1rem !important;
            margin: 50px;
            line-height: 1.5;
        }

    

        .section-title {
            font-weight: bold;
            margin-top: 20px;
        }
         .section-contenido {
           
        }

        .firma {
            margin-top: 40px;
            text-align: left;
        }

        .firmas-container {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
        }

        .firma p {
            margin: 5px 0;
        }

        .huella {
            width: 150px;
            height: 150px;
            border: 1px solid #000;
            display: inline-block;
            vertical-align: middle;
            text-align: center;
            line-height: 150px;
            margin-left: 40px;
        }

        .justify-text {
            text-align: justify;
        }
    </style>
     {!! cssInLine('css/oficio.css') !!}
</head>
@php
    $datos = $reporteConsentimientoParto;
    $paciente = $datos->Paciente;
    $establecimiento = establecimiento();
    $callbackFn = function ($item) {
        return '(' . ($item->Codigo ?? $item->CodigoCIE10) . ') ' . $item->Descripcion;
    };
    // dd($solicitud);
@endphp

<body>

    <h2>
        CONSENTIMIENTO INFORMADO PARA PARTO VAGINAL LUEGO DE UNA CESAREA<br>
       
    </h2>
   
  <div class="justify-text">
    <p>NOMBRE DEL PACIENTE: <strong class="cqx_csnmt_dotted">{{ $datos->Paciente->ApellidosNombres }}</strong> 
       

    </p>
       <p>
        Historia Clínica N° <strong>{{ $datos->Paciente->NroDocumento }}</strong>
        Fecha: <strong class="cqx_csnmt_dotted">{{ \Illuminate\Support\Carbon::now()->format('d-m-Y') }}</strong>
        &nbsp;|&nbsp;
        Hora: <strong class="cqx_csnmt_dotted">{{ \Illuminate\Support\Carbon::now()->format('h:i A') }}</strong>
       
    </p>

    <div >

    <p >
        Reconozco y comprendo que tengo la opción de someterme a un parto vaginal después de una cesárea anterior y el procedimiento adecuado se realizará en el momento oportuno durante mi embarazo.
    </p>

    <p>
        El diagnóstico actual en esta atención es EMBARAZO CON ANTECEDENTE DE CESÁREA ANTERIOR y el nacimiento del bebé puede ser de la siguiente manera:
    </p>

    <ul>
        <li>A través del canal del parto con o sin uso de episiotomía (“Corte vaginal”).</li>
    </ul>

    <p>
        Sin embargo, por causas independientes del actuar médico se pueden presentar complicaciones como:
    </p>

    <ul>
        <li>Posible ruptura de útero, dehiscencia de histerorrafia anterior que puede requerir histerectomía (extracción del útero) o reparación del útero con conservación del mismo. Teniendo en cuenta que el índice de ruptura de útero para una cesárea segmentaria anterior es bajo, de 0.2 – 1.2%.</li>
        <li>Cesárea de emergencia si la tentativa de parto vaginal luego resulta infructuosa.</li>
    </ul>

    <p>
        LA ALTERNATIVA PRÁCTICA PARA ESTE PROCEDIMIENTO ES UNA CESÁREA ELECTIVA REPETIDA:
        Si opto por no someterme al procedimiento anterior, mi pronóstico implica aumento de riesgos para mí y mi bebé, así como:
    </p>

    <ol>
        <li>Daño de órganos contiguos como vejiga, intestinos, trompas uterinas, ovarios y vasos sanguíneos importantes que requiera reparación u extracción del órgano afectado.</li>
        <li>Posible formación de fístula o comunicación causada por lesión en intestinos, vejiga y uréter.</li>
    </ol>

    <p>
        Al firmar este consentimiento, reconozco que he leído y/o que me han explicado en términos generales y comprendo su contenido. Además, se me ha dado amplia oportunidad para formular preguntas y todas ellas han sido respondidas a mi entera satisfacción.
    </p>

    <p>
        Por el presente solicito voluntariamente y autorizo a los médicos del HOSPITAL GENERAL DE JAÉN, la atención de mi PARTO VAGINAL DESPUÉS DE UNA CESÁREA
    </p>

    <p>
        He sido informada por el equipo médico que me atiende sobre los beneficios más habituales de la estancia en esta unidad prestadora de servicios de salud y las consecuencias que pueden presentarse en caso de no cumplir con el formato de prevención expuesto. La información me ha sido dada de manera comprensible y mis preguntas han sido contestadas. Entiendo que en cualquier momento puedo revocar este consentimiento si esa es mi voluntad. También podré contactar con el equipo médico para resolver cualquier duda que tenga.
    </p>

</div>
   <table style="border: none; border-collapse: collapse; width: 100%; margin-top:650px">
    <tr>
        <td colspan="4" style="text-align: center; vertical-align: bottom; height: 70px; border: none;">
            <div style="border-top: 2px solid black; width: 50%; margin: 0 auto;"></div>
            <span style="display: block; margin-top: 5px; ">FIRMA DEL PACIENTE</span>
        </td>
        <td colspan="4" style="text-align: center; vertical-align: bottom; height: 70px; border: none;">
            <div style="border-top: 2px solid black; width: 50%; margin: 0 auto;"></div>
            <span style="display: block; margin-top: 5px; ">FIRMA DEL MÉDICO</span>
        </td>
    </tr>
    <tr>
        <td colspan="4" style="text-align: center; border: none;">
            <span style="display: block; margin-top: 5px; ">DNI: {{ $datos->Paciente->NroDocumento }}</span>
        </td>
        <td colspan="4" style="border: none;"></td>
    </tr>

    <tr>
        <td colspan="4" style="text-align: center; border: none; padding-top: 20px;">
            <div class="huella"  style="margin-left: 5px;">HUELLA</div>
        </td>
        <td colspan="4" style="border: none;"></td>
    </tr>
</table>


</body>

</html>
