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
    <p>Establecimiento de salud <strong class="cqx_csnmt_dotted">{{ $establecimiento->nombre }}</strong> Fecha
        <strong class="cqx_csnmt_dotted">{{ \Illuminate\Support\Carbon::now()->format('d-m-Y') }}</strong>.
    </p>

    <p>Yo <strong class="cqx_csnmt_dotted">{{ $datos->Paciente->ApellidosNombres }}</strong> identificado con Documento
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

    <table style="border: none; border-collapse: collapse; width: 100%; margin-top:320px">
        <tr>
            <td colspan="4" style="text-align: center; vertical-align: bottom; height: 70px; border: none;">
                <div style="border-top: 2px solid black; width: 50%; margin: 0 auto;"></div>
                <span style="display: block; margin-top: 5px; font-size: 13px;">Firma paciente o representante</span>
            </td>
            <td colspan="4" style="text-align: center; vertical-align: bottom; height: 70px; border: none;">
                <div style="border-top: 2px solid black; width: 50%; margin: 0 auto;"></div>
                <div style="display: flex; justify-content: center; align-items: center; height: 30px;">
                    <span style="text-align: center; line-height: 1.2; font-size: 13px;">
                        Firma y sello del profesional de la salud<br>que informa
                    </span>
                </div>
            </td>

        </tr>
        <tr>
            <td colspan="4" style="text-align: center; border: none;">
                <span style="display: block; margin-top: 5px; font-size: 13px;">DNI:
                    {{ $datos->Paciente->NroDocumento }}</span>
            </td>
            <td colspan="4" style="border: none;"></td>
        </tr>

        <tr>
            <td colspan="4" style="text-align: center; border: none; padding-top: 20px;">
                <div class="huella" style="margin-left: 5px; ">HUELLA</div>
            </td>
            <td colspan="4" style="border: none;"></td>
        </tr>
    </table>

</body>

</html>
