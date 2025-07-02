<!DOCTYPE html>
<html lang="es">


<head>
    <meta charset="UTF-8">
    <title>CONSENTIMIENTO DE INFORMACION GENERAL</title>
    <style scoped>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px !important;
            margin: 40px;
            line-height: 1.5;
        }

        h2 {
            text-align: center;
            font-size: 18px;
            margin-top: -25px;
            /* ajusta según qué tan pegado quieras */
            margin-bottom: 0;
            padding: 0;
            line-height: 1.2;
        }


        .section-title {
            font-weight: bold;
            margin-top: -10px;
            margin-bottom: 0;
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
            margin-top: 0;
        }
    </style>
    {!! cssInLine('css/oficio.css') !!}
</head>
@php
    $datos = $reporteConsentimiento;
    $paciente = $datos->Paciente;
    $establecimiento = establecimiento();

    // dd($solicitud);

@endphp

<body>

    <h2>
        CONSENTIMIENTO DE INFORMACIÓN GENERAL<br>
        <span style="font-weight: normal;">EN PREVENCIÓN DE SEGURIDAD DEL USUARIO EXTERNO</span>
    </h2>
    {{-- <p>Establecimiento de salud <strong class="cqx_csnmt_dotted">{{ $establecimiento->nombre }}</strong> Fecha
        <strong class="cqx_csnmt_dotted">{{ \Illuminate\Support\Carbon::now()->format('d-m-Y') }}</strong>.
    </p> --}}

    <p>Yo <strong class="cqx_csnmt_dotted">{{ $datos->Paciente->ApellidosNombres }}</strong>, identificado con Documento
        <strong class="cqx_csnmt_dotted">({{ $datos->Paciente->DocIdentidad->Descripcion }})</strong> N° <strong
            class="cqx_csnmt_dotted">{{ $datos->Paciente->NroDocumento }}</strong> domiciliado en
        ({{ $datos->Paciente->DireccionDomicilio }}),
        doy fe que me brindaron la información correspondiente en:
    </p>

    <p class="section-title">PREVENCIÓN EN SEGURIDAD SEXUAL</p>
    <ol class="justify-text">
        <li>Se encuentra terminantemente prohibido, dirigirse al personal de salud, y no permitir por parte de los
            usuarios internos ningún comentario con palabras de índole sexual.</li>
        <li>Queda terminantemente prohibido tener relaciones sexuales en las instalaciones del hospital.</li>
        <li>Toda agresión sexual que se ocasione en las instalaciones del hospital se informa en las áreas
            correspondientes, para su debido proceso legal.</li>
        <li>Todo paciente que acuda al hospital debe permanecer solo en el área de su atención, en el caso de
            movilizarse a otra área se informara al personal de salud de turno o seguridad. Quedando de esta manera,
            prohibido la entrada de usuarios externos a cualquier habitación que no sea la propia.</li>
        <li>Me ofrecen la opción de que un familiar o un miembro del personal del mismo género esté presente durante
            procedimientos íntimos si así lo solicito. Esto para ayudar a reducir la ansiedad y aumentar la sensación de
            seguridad.</li>
        <li>Me informan mantener una cultura de respeto, con los demás pacientes y el personal de salud que me atienden,
            y exigir el mismo nivel de respeto por parte de ellos.</li>
    </ol>

    <p class="section-title">PREVENCIÓN DE ÚLCERAS POR PRESIÓN</p>
    <ol class="justify-text">
        <li>Se me informa que los cambios de posición periódicamente en un lapso entre cambios menor a 2 hora, previenen
            la aparición de heridas por presión en la piel en talones, caderas y sacro.</li>
        <li>Se me informa mantener la piel limpia y seca, con los cuidados correspondientes de higiene, para evitar la
            resequedad o irritación.</li>
        <li>Se me informa evitar cruzar las piernas o permanecer en la misma posición durante mucho tiempo. </li>
    </ol>

    <p class="section-title">PREVENCIÓN DE CAÍDAS DEL PACIENTE</p>
    <ol class="justify-text">
        <li>Se informa a mi familiar y a mí, sobre los riesgos de caídas y las medidas preventivas que deben seguir,
            como pedir ayuda antes de levantarme.</li>
        <li>En caso de tener dificultad para levantarme (ya sea por medicación o estado físico u otra causalidad), se me
            ha indicado la presencia de una alarma en la cama, para recibir asistencia.</li>
        <li>En caso de querer ir a los servicios higiénicos, se me ha indicado que puedo solicitar asistencia de un
            personal de salud para que me acompañe y me ayude a deambular si así lo ameritase.</li>
    </ol>

    <p class="section-title">PREVENCIÓN DE FUGA DEL PACIENTE</p>
    <ol class="justify-text">
        <li>Se informa a mi familiar y a mí persona, sobre los riesgos de fuga, y la utilidad de los brazaletes para
            ayudarnos en la identificación como rastreo en ambientes fuera de nuestra unidad de salud.</li>
        <li>Se me informa que, en el caso de fugas, se activará un protocolo anti fuga y se usará vigilancia con
            personal de seguridad para promover la vigilancia activa.</li>
        <li>Se me informa, que lo riesgos de fuga, afecta activamente a mi salud, por lo que se contará como mal apego
            al tratamiento médico y puede perjudicar la evolución de mi situación actual de salud, llevando a las
            consecuencias patológicas.</li>
    </ol>

    <p class="section-title">PREVENCIÓN DE SEGURIDAD DEL PACIENTE</p>
    <p class="justify-text">
        He sido informada por el equipo médico que me atiende, los beneficios más habituales de la estancia en esta
        unidad prestadora de servicios de salud y las consecuencias que pueden presentarse en caso no cumplir con el
        formato de prevención expuesto. La información me ha sido dada de manera comprensible y mis preguntas han sido
        contestadas, y entendiendo que en cualquier momento puedo revocar este consentimiento si esa es mi voluntad.
        También podré contactar con el equipo médico para resolver cualquier duda que tenga.
    </p>
    <table style="border: none; border-collapse: collapse; width: 100%;">
        <tr>
            <!-- HUELLA -->
            <td colspan="6" style="text-align: left; border: none; padding-top: 20px;">
                <div class="huella" style="margin-left: 15px;">Huella</div>
            </td>

            <!-- Firma del Paciente -->
            <td colspan="6" style="text-align: center; border: none; padding-top: 60px;">
                <div style="border-top: 1px solid #000; width: 150px; margin: 0 auto;"></div>
                <p style="margin: 4px 0 2px 0;">Firma del paciente o representante</p>
                <p style="margin: 0;">Doc. Ident. N°: {{ $datos->Paciente->NroDocumento ?? '__________' }}</p>

            </td>
            <td colspan="6" style="text-align: center; border: none; padding-top: 60px;">
                <div style="border-top: 1px solid #000; width: 220px; margin: 0 auto;"></div>
                <p style="margin: 4px 0 2px 0;"> Firma y sello del profesional de la salud</p>
            </td>
            <!-- Firma del Consejero -->
        </tr>
    </table>


</body>

</html>
