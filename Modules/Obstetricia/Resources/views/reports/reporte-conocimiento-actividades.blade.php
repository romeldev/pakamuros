<!DOCTYPE html>
<html lang="es">


<head>
    <meta charset="UTF-8">
    <title>CONSENTIMIENTO DE INFORMACION GENERAL</title>
    <style scoped>
        body {
            font-family: Arial, sans-serif;
            font-size: 1rem !important;
            margin: 40px;
            line-height: 1.5;
        }

        h2 {
            text-align: center;
            font-size: 1.2rem;
            margin-bottom: 20px;

        }

        .section-title {
            font-weight: bold;
            margin-top: 20px;
        }

        .section-contenido {}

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
            height: 90px;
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
    $datos = $reporteConsentimientoDocencia;
    $paciente = $datos->Paciente;
    $empleado = $datos->Responsable;
    $establecimiento = establecimiento();
    $callbackFn = function ($item) {
        return '(' . ($item->Codigo ?? $item->CodigoCIE10) . ') ' . $item->Descripcion;
    };
    // dd($solicitud);
@endphp

<body>

    <h2>
        CONSENTIMIENTO INFORMADO PARA LAS ACTIVIDADES DE DOCENCIA DURANTE LA ATENCION DE SALUD<br>
    </h2>
    <p style="text-align: justify;">Señor(a)  <strong>{{ strtoupper(str_replace(["\n", "\r"], '', $datos->Paciente->ApellidosNombres)) }}</strong>, </p>
    <p class="justify-text"> usted viene a este establecimiento de salud para recibir atenciones sanitarias, las mismas
        que serán
        brindadas por un profesional médico y/o de las ciencias de la salud que a la vez es docente; este
        profesional se encuentra acompañado de sus alumnos, quienes debieran aprender sobre la enfermedad que usted
        tiene; solo observaran, tal vez podrán entrevistarlo (a) o participar en algún procedimiento médico que
        realice el profesional docente; siempre y cuando usted autorice que ellos estén presentes o conservar con
        usted o participar en el procedimiento que el realice el profesional de la salud tratante.
        Estas actividades docentes se realizarán respetando sus derechos establecidos en la Ley N° 29414, Ley que
        establece los derechos de las personas usuarias de los servicios de salud, y su reglamento, aprobado por
        Decreto Supremo N° 027-2015-SA; sobre el cual aclararemos toda duda o inquietud que usted pueda tener al
        respecto. Tenga la plena seguridad que al amparo de la Ley N° 29733, Ley de protección de Datos Personales y
        su Reglamento aprobado mediante Decreto Supremo N° 003-2013-JUS; resguardaremos en todo el momento su
        intimidad, confidencialidad de sus datos personales, información sobre su enfermedad, creencias, orientación
        sexual, religión, hábitos o costumbres culturales, en cumplimientos de las Leyes y Reglamentos en mención.
        Considerando que el Reglamento de la Ley N°29414, señala que toda persona tiene derecho a otorgar o negar su
        consentimiento de forma libre y voluntaria, para la exploración, tratamiento o exhibición de imágenes con
        fines docentes; luego de la información brindada, le solicitamos su CONSENTIMIENTO si así usted lo
        considera, para que los estudiantes de las ciencias de la salud participen en su atención. Su autorización
        contribuye que, en un futuro cercano, ya profesionales, ellos también puedan atender adecuadamente a otras
        personas.
        Si posteriormente decidiera no continuar con la participación de alumnos, hable con su médicos tratante para
        REVOCAR o DESAUTORIZAR en cualquier momento el consentimiento que usted brindo anteriormente. Cualquiera
        fuera su decisión, esta no afectara la calidad de atención a la que usted tiene derecho.
    </p>
    <h2>
        EXPRESION DEL CONSENTIMIENTO INFORMADO<br>
    </h2>
    <p>
        Fecha: <strong class="cqx_csnmt_dotted">{{ \Illuminate\Support\Carbon::now()->format('d-m-Y') }}</strong>
        &nbsp;|&nbsp;
        Hora: <strong class="cqx_csnmt_dotted">{{ \Illuminate\Support\Carbon::now()->format('h:i A') }}</strong>
    </p>
      <p style="text-align: justify;">Yo  <strong>{{ strtoupper(str_replace(["\n", "\r"], '', $datos->Paciente->ApellidosNombres)) }}</strong> </p>

    <p style="text-align: justify;">

        Identificado(a) con Documento
        <strong>({{ $datos->Paciente->DocIdentidad->Descripcion }})</strong>
        N° <strong>{{ $datos->Paciente->NroDocumento }}</strong>,
        e Historia Clínica N° <strong>{{ $datos->Paciente->NroDocumento }}</strong>.
    </p>
        <p class="justify-text"> Declaro haber sido informado (a) de las actividades de docencia 
            que se realizaran durante mi atención en el establecimiento de salud y resueltas todas mis 
            inquietudes y preguntas al respecto, consciente de mis derechos y en forma voluntaria, en 
            cumplimiento del artículo N° 119 del Decreto Supremo 013-2006-SA; SI (    ) NO (    ) doy 
            mi consentimiento para que dos estudiantes (02) de las ciencias de la salud participen durante mi 
            atención, bajo la supervisión y observación, del profesional de la salud docente. Si se requiere la 
            grabación de un video o audio o toma fotográfica u otro medio de registro y únicamente como parte de 
            material de enseñanza o docencia, no seré identificado (a);
    </p>
    </p>
      <p style="text-align: justify;">Si consiento que sea grabado: Video (   ) Audio (   )  Toma fotográfica  (   ) </p>
      <p style="text-align: justify;">No consiento que sea grabado: Video (   )  Audio (   )   Toma fotográfica  (   ) </p>


    

  <div style="border: 1px solid black; padding: 15px; margin-top: 300px;">
    <table style="border: none; border-collapse: collapse; width: 100%;">
        <tr>
            {{-- Firma paciente --}}
            <td colspan="6" style="text-align: center; vertical-align: bottom; height: 70px; border: none;">
                <div style="border-top: 2px solid black; width: 50%; margin: 0 auto;"></div>
                <span style="display: block; margin-top: 5px;">
                    Firma o huella digital del paciente o representante legal
                </span>
                <span style="display: block; margin-top: 5px;">
                    DNI: {{ $datos->Paciente->NroDocumento ?? '______________' }}
                </span>
            </td>

            {{-- Huella paciente --}}
            <td colspan="6" style="text-align: center; border: none; padding-top: 20px;">
                <div class="huella" style="margin-left: 5px;">HUELLA</div>
            </td>
        </tr>

        <tr>
            {{-- Firma profesional --}}
            <td colspan="6" style="text-align: center; vertical-align: bottom; height: 70px; border: none;">
                <div style="border-top: 2px solid black; width: 50%; margin: 0 auto;"></div>
                <span style="display: block; margin-top: 5px;">
                    Firma y sello del profesional de la salud docente que informa y toma el consentimiento
                </span>
                <span style="display: block; margin-top: 5px;">
                    DNI: {{ $datos->Responsable->DNI ?? '______________' }}
                </span>
            </td>

            {{-- Huella profesional --}}
            <td colspan="6" style="text-align: center; border: none; padding-top: 20px;">
                <div class="huella" style="margin-left: 5px;">HUELLA</div>
            </td>
        </tr>
    </table>
</div>
     <h2>
       REVOCATORIA / DESAUTORIZACION DEL CONSENTIMIENTO<br>
    </h2>
  @php
    $fecha = \Illuminate\Support\Carbon::now();
@endphp

<p>
    Fecha: <span style="display: inline-block; border-bottom: 1px dotted #000; width: 140px; text-align: center;">
        {{ $fecha->format('d') }}
    </span>
    de <span style="display: inline-block; border-bottom: 1px dotted #000; width: 160px; text-align: center;">
        {{ $fecha->formatLocalized('%B') }}
    </span>
    del <span style="display: inline-block; border-bottom: 1px dotted #000; width: 80px; text-align: center;">
        {{ $fecha->format('Y') }}
    </span>
</p>
    
  <div style="border: 1px solid black; padding: 15px; margin-top: 30px;">
    <table style="border: none; border-collapse: collapse; width: 100%;">
        <tr>
            {{-- Firma paciente --}}
            <td colspan="6" style="text-align: center; vertical-align: bottom; height: 70px; border: none;">
                <div style="border-top: 2px solid black; width: 50%; margin: 0 auto;"></div>
                <span style="display: block; margin-top: 5px;">
                    Firma o huella digital del paciente o representante legal
                </span>
                <span style="display: block; margin-top: 5px;">
                    DNI: {{ $datos->Paciente->NroDocumento ?? '______________' }}
                </span>
            </td>

            {{-- Huella paciente --}}
            <td colspan="6" style="text-align: center; border: none; padding-top: 20px;">
                <div class="huella" style="margin-left: 5px;">HUELLA</div>
            </td>
        </tr>

        <tr>
            {{-- Firma profesional --}}
            <td colspan="6" style="text-align: center; vertical-align: bottom; height: 70px; border: none;">
                <div style="border-top: 2px solid black; width: 50%; margin: 0 auto;"></div>
                <span style="display: block; margin-top: 5px;">
                    Firma o huella digital del paciente o representante legal
                </span>
                <span style="display: block; margin-top: 5px;">
                    DNI: {{ $datos->Profesional->NroDocumento ?? '______________' }}
                </span>
            </td>

            {{-- Huella profesional --}}
            <td colspan="6" style="text-align: center; border: none; padding-top: 20px;">
                <div class="huella" style="margin-left: 5px;">HUELLA</div>
            </td>
        </tr>
    </table>
</div>


    

</body>


</html>
