<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Consentimiento</title>

    {!! cssInLine('css/oficio.css') !!}
    <style>
        /*.text-size {
            font-size: 12px;
        }*/
        .signature-table {
            width: 100%;
            text-align: center;
            margin: 0 auto;
            border-collapse: collapse;
        }
        .signature-cell {
            padding: 20px; /* Espaciado interno */
        }
    </style>

</head>
<body>
    {{-- TITULO --}}
    <div class="text-center">
        <h3>{{ $consentimiento->TipoConsentimiento->Descripcion }}</h3>
    </div>
    <div class="text-right text-size">
       {{ optional($distrito)->Nombre}}, {{ now()->format('d/m/Y') }}
    </div>
    <br>
    <div class="text-justify text-size">
        YO {{ $consentimiento->Paciente->ApellidosNombres}} IDENTIFICADO CON {{$consentimiento->TipoDocumento->Descripcion}} N° {{ $consentimiento->NroDoc}} 
        domiciliado en {{ $consentimiento->Paciente->DireccionDomicilio }}, doy fe que me brindaron la información correspondiente en:
        <br><br>
        PREVENCIÓN EN SEGURIDAD SEXUAL
        <br>
        1. Se encuentra terminantemente prohibido, dirigirse al personal de salud, y no permitir por parte de los usuarios internos ningún comentario con palabras de índole sexual.<br>
        2. Queda terminantemente prohibido tener relaciones sexuales en las instalaciones del hospital.<br>
        3. Toda agresión sexual que se ocasione en las instalaciones del hospital se informa en las áreas correspondientes, para su debido proceso legal.<br>
        4. Todo paciente que acuda al hospital debe permanecer sólo en el área de su actención, en el caso de movilizarse a otra área se informará al personal de salud de turno o seguridad.
           Quedando de esta manera, prohibido la entrada de usuarios externos a cualquier habitación que no sea la propia.<br>
        5. Me ofrecen la opcón de que un familiar o un miembro del personal del mismo género esté presente durante procedimientos íntimos si así lo solicitó. Esto para ayudar a reducir la ansiedad y aumentar la sensación de sguridad.<br>
        6. Me informan matener una cultura de respeto, con los demás pacientes y el personal de salud que me atienden, y exigir el mismo nivel de respeto por parte de ellos.<br><br>

        PREVENCIÓN DE ULCERAS POR PRESIÓN
        <br>
        1. Se me informa que los cambios de posición periódicamente en un lapso entre cambios menor a 2 hora, previenen la aparición de heridas por presión en la piel en talones, caderas y sacro.<br>
        2. Se me imforma mantener la piel limpia y seca, con los cuidados correspondientede higiene, para evitar la resequidad o irritación.<br>
        3. Se me informa evitar cruzar las piernas o permanecer en la misma posición durante mucho tiempo.<br><br>

        PREVENCIÓN DE CAIDAS DEL PACIENTE
        <br>
        1. Se informa a mi familiar y a mí, sobre los riesgos de caidas y las medidas preventivas que deben seguir, como pedir ayuda antes de levantarme.<br>
        2. En caso de tener dificultad para levantarme (ya sea por medicación o estado físico u otra causalidad), se me ha indicado la presencia una alarma en la cama, para recibir asistencia.<br>
        3. En caso de querer ir a los servicios higiénicos, se me ha indicado que puedo solicitar asistencia de un personal se salud para que me acompañe y me ayude a deambular si así lo amerite.<br><br>

        PREVENCIÓN DE FUGA DEL PACIENTE
        <br>
        1. Se informa a mi familiar y a mi persona, sobre los riesgos de fuga, y la utilidad de los brazaletes para ayudarnos en la identificación como rastreo en ambientes fuera de nuestra unidad de salud.<br>
        2. Se me informa que, en caso de fugas, se activará un protocolo anti fuga y se usará vigilancia con personal de seguridad para promover la vigilancia activa.<br>
        3. Se me informa, que los riesgos de fuga, afecta activamente mi salud, por lo que se contará como mal apego al tratamiento médico y puede perjudicar la evolución de mi situación actual de salud, llevando a las consecuencias patológicas.<br><br>

        PREVENCIÓN DE SEGURIDAD DEL PACIENTE
        <br>
        He sido informado por el equipo médico que me aiende, los beneficios más habituales de la estancia en esta unidad prestadora de servicios de salud y las consecuencias que pueden presentarse en caso no cumplir con el formado de
        prevención expuesto. La información me ha sido dada de manera comprensible y mis preguntas han sido contestadas, y entendiendo que en cualquier momento puedo revocar este consentimiento si esa es mi voluntad. También podré
        contactar con le equipo médico para resolver cualquier duda que tenga.<br>

    </div>

    <table class="signature-table text-size" style="margin-top: 100px">
        <tr>
            <td class="signature-cell">
                ----------------------------------------------------<br>
                Firma o huella digital del paciente o <br>
                representante legal<br>
                {{ $consentimiento->TipoDocumentoRepresentante->Descripcion}}: {{ $consentimiento->NroDocRepresentante}}
            </td>
            <td class="signature-cell">
                -----------------------------------------------------<br>
                Firma y sello del personal que informa<br>
                {{ $consentimiento->UsuarioRegistra->TipoDocumento->Descripcion}}: {{ $consentimiento->UsuarioRegistra->NroDocumento }} 
            </td>
        </tr>
    </table>    

</body>
</html>
