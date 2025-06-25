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
    $datos = $reporteConsentimientoImplantes;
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
        CONSENTIMIENTO INFORMADO Y SOLICITUD PARA LA INSERCION DEL IMPLANTE SUBDERMICO<br>
    </h2>
    <p style="text-align: justify;">Yo
        <strong>{{ strtoupper(str_replace(["\n", "\r"], '', $datos->Paciente->ApellidosNombres)) }}</strong>
    </p>
    <p>
        Identificado con Documento
        <strong class="cqx_csnmt_dotted">({{ $datos->Paciente->DocIdentidad->Descripcion }})</strong> N° <strong
            class="cqx_csnmt_dotted">{{ $datos->Paciente->NroDocumento }} </strong>
    </p>
    <div style="text-align: justify; font-family: Arial, sans-serif; font-size: 14px; line-height: 1.6;">

        <p>Declaro que he sido informada y comprendo lo siguiente sobre el uso del <strong>implante subdérmico
                anticonceptivo</strong>:</p>

        <ul>
            <li>El implante subdérmico es un método anticonceptivo temporal y tiene una duración de 3 años.</li>
            <li>Ningún método anticonceptivo es perfecto y que algunas mujeres han quedado embarazadas mientras usan el
                implante (1 de cada 1000 mujeres durante el primer año de uso).</li>
            <li>El implante no te protegerá contra la infección por VIH u otras infecciones de transmisión sexual y que
                debo usar condiciones para protegerme contra estas infecciones.</li>
            <li>Tiene beneficios, riesgos, efectos secundarios que los he entendido con claridad.</li>
            <li>Algunos medicamentos pueden interactuar con el implante y disminuir su eficacia como anticonceptivo.
                Debo informar a todos mis proveedores de atención medica que estoy usando un implante anticonceptivo.
            </li>
            <li>Declaro que no estar embarazada y si en el momento de la aplicación no estuviera menstruando, asumo la
                responsabilidad por un posible embarazo en curso, no obstante habérseme realizado, de ser necesario, una
                prueba de embarazo con resultado negativo.</li>
            <li>Debo informar si alguna vez he tenido alguno de los siguientes problemas antes de usar el implante
                anticonceptivo subdérmico:
                <ul style="list-style-type: disc; margin-left: 20px;">
                    <li>Coágulos de sangre en los pulmones, las piernas o el cerebro.</li>
                    <li>Sangrado inexplicable de la vagina.</li>
                    <li>Inflamación de las venas.</li>
                    <li>Cáncer de seno o útero.</li>
                    <li>Enfermedad hepática.</li>
                    <li>Enfermedad cardiaca o accidente cerebrovascular.</li>
                </ul>
            </li>
        </ul>
        <p>He informado al proveedor de atención de planificación familiar si alguna vez he tenido alguno de los
            siguientes problemas, de modo que me ha podido explicar los problemas que se pueden presentar si uso un
            implante anticonceptivo subdérmico:
        <ul style="list-style-type: disc; margin-left: 20px;">
            <li>Diabetes.</li>
            <li>Colesterol alto.</li>
            <li>Dolores de cabeza.</li>
            <li>Convulsiones o epilepsia.</li>
            <li>Enfermedad de la vesícula biliar o renal.</li>
            <li>Depresión.</li>
            <li>Presión arterial alta o hipertensión.</li>
        </ul>
        </p>

        <p>Los efectos secundarios asociados que pudieran presentarse a veces con el implante anticonceptivo subdérmico
            incluyen:</p>
        <ul style="list-style-type: disc; margin-left: 20px;">
            <li>Cambios en el patrón de sangrado mensual, o incluso la ausencia de periodos menstruales.</li>
            <li>Manchado o sangrado entre periodos.</li>
            <li>Aumento de peso.</li>
            <li>Dolores de cabeza.</li>
            <li>Acné.</li>
            <li>Cambios en el estado de ánimo, nerviosismo.</li>
        </ul>

        <p> Se pueden presentar algunos problemas relacionados con la inserción o en el retiro del implante:</p>
        <ul>
            <li>Dolor, irritación, inflamación o hematomas en el lugar de inserción/retiro en el brazo.</li>
            <li>Tejido cicatricial grueso alrededor del implante que dificulta su retiro.</li>
            <li>Infección en el lugar de inserción/ retiro.</li>
            <li>Se debe retirar al final de tres años, pero se puede quitar antes si lo desea.</li>
            <li>Si tengo problemas puedo ubicar a un proveedor de atención de planificación familiar para solicitar
                ayuda</li>
        </ul>


        <p>
            Por tanto, después de recibir información sobre este método anticonceptivo y reflexivo sobre
            las opciones que tengo, he elegido en forma voluntaria la opción del implante subdérmico, por lo
            que solicito y autorizo su inserción. Para tal fin he brindado al personal de salud información
            veraz sobre mis antecedentes y estado de salud y me comprometo a seguir las indicaciones y asistir
            a los controles posteriores a la inserción del implante en las fechas que se me indique.
            Declaro además que esta decisión ha sido tomada sin presión ni promesa de beneficio de ningún tipo.
            .
        </p>

        <p> Fecha:<strong class="cqx_csnmt_dotted">{{ \Illuminate\Support\Carbon::now()->format('d-m-Y') }}</strong>.</p>

    </div>




    <table style="border: none; border-collapse: collapse; width: 100%; margin-top: 100px">
        <tr>
            <td colspan="4" style="text-align: center; vertical-align: bottom; height: 70px; border: none;">
                <div style="border-top: 2px solid black; width: 50%; margin: 0 auto;"></div>
                <span style="display: block; margin-top: 5px; font-weight: bold;">Firma del paciente
                    PACIENTE</span>
            </td>
            <td colspan="4" style="text-align: center; vertical-align: bottom; height: 70px; border: none;">
                <div style="border-top: 2px solid black; width: 50%; margin: 0 auto;"></div>
                <span style="display: block; margin-top: 5px; font-weight: bold;">Firma y sello de el/la Medico/
                    cirujano/ u Obstetra </span>
            </td>
        </tr>
        <tr>
            <td colspan="4" style="text-align: center; border: none;">
                <span style="display: block; margin-top: 5px; font-weight: bold;">DNI:
                    {{ $datos->Paciente->NroDocumento }}</span>
            </td>
            <td colspan="4" style="border: none;"></td>
        </tr>

        <tr>
            <td colspan="4" style="text-align: center; border: none; padding-top: 20px;">
                <div class="huella" style="margin-left: 5px;">HUELLA</div>
            </td>
            <td colspan="4" style="border: none;"></td>
        </tr>

    </table>
    <p> <strong class="cqx_csnmt_dotted">Si la usuaria es analfabeta un pariente o testigo deberá firmar la siguiente declaración.</strong>
        Quien suscribe es testigo que la usuaria conoce y comprende el contenido del documento y ha impreso su huella
        digital en mi presencia, manifestando su conformidad con el mismo.
    </p>
 
    <p> Fecha:<strong class="cqx_csnmt_dotted">{{ \Illuminate\Support\Carbon::now()->format('d-m-Y') }}</strong>.</p>

    <table style="border: none; border-collapse: collapse; width: 100%; margin-top: 100px">
        <tr>
            <td colspan="4" style="text-align: center; vertical-align: bottom; height: 70px; border: none;">
                <div style="border-top: 2px solid black; width: 50%; margin: 0 auto;"></div>
                <span style="display: block; margin-top: 5px; font-weight: bold;">Firma del paciente
                    PACIENTE</span>
            </td>
            <td colspan="4" style="text-align: center; vertical-align: bottom; height: 70px; border: none;">
                <div style="border-top: 2px solid black; width: 50%; margin: 0 auto;"></div>
                <span style="display: block; margin-top: 5px; font-weight: bold;">Nombre de la/el Testigo </span>
            </td>
            <td colspan="4" style="text-align: center; border: none; padding-top: 20px;">
                <div class="huella" style="margin-left: 5px;">HUELLA</div>
            </td>
            <td colspan="4" style="border: none;"></td>
        </tr>
        <tr>
            <td colspan="4" style="text-align: center; border: none;">
                <span style="display: block; margin-top: 5px; font-weight: bold;">DNI:
                    {{ $datos->Paciente->NroDocumento }}</span>
            </td>
            <td colspan="4" style="border: none;"></td>
        </tr>
    </table>
</body>
</html>
