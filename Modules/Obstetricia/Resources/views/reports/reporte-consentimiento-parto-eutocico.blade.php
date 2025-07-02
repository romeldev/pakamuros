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
            width: 80px;
            height: 80px;
            border: 1px solid #000;
            display: inline-block;
            vertical-align: middle;
            text-align: center;
            line-height: 200px;
            margin-left: 40px;
        }


        .justify-text {
            text-align: justify;
        }
    </style>
    {!! cssInLine('css/oficio.css') !!}
</head>
@php
    $datos = $reportePartoEutocico;
    $paciente = $datos->Paciente;
    $establecimiento = establecimiento();
    $callbackFn = function ($item) {
        return '(' . ($item->Codigo ?? $item->CodigoCIE10) . ') ' . $item->Descripcion;
    };
    // dd($solicitud);
@endphp

<body>

    <h2>
        FORMATO DE CONSENTIMIENTO INFORMADO PARA PARTO EUTOCICO CON ACOMPAÑANTE
    </h2>
    <p> Fecha
        <strong class="cqx_csnmt_dotted">{{ \Illuminate\Support\Carbon::now()->format('d-m-Y') }}</strong>
    </p>
    <table class="justify-text" style="border: none; border-collapse: collapse; width: 100%; justify-text">
        <tr>
            <td>
                <p>Yo <strong class="cqx_csnmt_dotted">{{ $datos->Paciente->ApellidosNombres }}</strong> &nbsp;de&nbsp;
                    {{ $datos->EdadText }} años, identificada con Documento
                    <strong class="cqx_csnmt_dotted">({{ $datos->Paciente->DocIdentidad->Descripcion }})</strong> N°
                    <strong class="cqx_csnmt_dotted">{{ $datos->Paciente->NroDocumento }}</strong> grado de instrucción
                    <span
                        style="display: inline-block; border-bottom: 1px dotted #000; width: 300px; text-align: center;"></span>
                    con Historia Clínica N° <strong>{{ $datos->Paciente->NroDocumento }}</strong>, religión Católica (
                    ), Cristiana
                    ( ); Evangélico( ); Mormón ( ); Otros ( )
                    <span
                        style="display: inline-block; border-bottom: 1px dotted #000; width: 500px; text-align: center;"></span>
                </p>
            </td>
        </tr>
    </table>
    <table class="justify-text" style="border: none; border-collapse: collapse; width: 100%;">
        <tr>
            <td>
                <p>En pleno uso de mis facultades mentales y de mis derechos de salud acepto que mi acompañante durante
                    mi trabajo
                    de parto sea
                    <span
                        style="display: inline-block; border-bottom: 1px dotted #000; width: 300px; text-align: center;"></span>,
                    identificada con Documento
                    <strong class="cqx_csnmt_dotted">({{ $datos->Paciente->DocIdentidad->Descripcion }})</strong> N°
                    <strong class="cqx_csnmt_dotted">{{ $datos->Paciente->NroDocumento }}</strong>
                    cuyo parentesco es <span
                        style="display: inline-block; border-bottom: 1px dotted #000; width: 500px; text-align: center;"></span>
                </p>
            </td>
        </tr>
    </table>




    <p class="justify-text">Quien participara brindándome apoyo durante todo el proceso de acuerdo a la información
        educativa en
        Psicoprofilaxis Obstétrica de Emergencia brindada por el obstetra de turno, cabe mencionar que tanto mi
        acompañante como yo, estamos informados en forma verbal y escrita de los procedimientos que se realizaran
        durante mi atención, así como si se presentara alguna complicación durante mi parto, mi acompañante se retirara
        de la sala de partos. Previa comunicación del personal encargado de la atención a fin de permitir la actuación
        del equipo de salud.</p>
    <p>Así mismo se nos ha explicado los beneficios de parto con acompañante, los cuales son:</p>
    <ul class="justify-text">
        <li>Fortalecer el vínculo familiar con la participación del padre en el proceso del parto.</li>
        <li>Apoyo efectivo, brindado seguridad y fuerza a la gestante en el trabajo de parto.</li>
        <li>Afianzar el apego entre la madre, niño y padre.</li>
        <li>Participación activa del acompañante en el proceso del parto.</li>
        <li>Satisfacción de la gestante de contar con su pareja en el momento sublime del nacimiento de su bebe.</li>
    </ul>
    <p class="justify-text">He realizado las preguntas que considere oportunas, todas las cuales han sido absueltas con
        respuestas que
        considero suficientes y aceptables; brindada en forma respetuosa y con claridad por el Médico Gineco- obstetra y
        el obstetra.</p>
    <p class="justify-text">Por lo tanto, en forma consiente y voluntaria doy mi consentimiento para que mi acompañante
        participe durante mi
        trabajo de parto teniendo pleno conocimiento de los posibles riesgos, complicaciones y beneficios que puedan
        presentarse en la atención del parto.</p>



    <table style="border: none; border-collapse: collapse; width: 100%; margin-top: 30px">
        <tr>
            {{-- Firma de la gestante --}}
            <td colspan="4" style="text-align: center; vertical-align: bottom; height: 70px; border: none;">
                <div style="border-top: 1px solid black; width: 70%; margin: 0 auto;"></div>
                <span style="display: block; margin-top: 5px; ">Firma de Gestante</span>
            </td>

            {{-- Huella de gestante --}}
            <td colspan="2" style="text-align: left; border: none; padding-top: 20px;">
                <div class="huella" style="margin-left: 15px;">Huella</div>
            </td>

            {{-- Firma de acompañante --}}
            <td colspan="4" style="text-align: center; vertical-align: bottom; height: 70px; border: none;">
                <div style="border-top: 1px solid black; width: 60%; margin: 0 auto;"></div>
                <span style="display: block; margin-top: 5px; ">Firma de Acompañante</span>
            </td>

            {{-- Huella de acompañante --}}
            <td colspan="2" style="text-align: center; border: none; padding-top: 20px;">
                <div class="huella" style="margin-left: 5px;">Huella</div>
            </td>
        </tr>

        <tr>
            {{-- DNI de gestante --}}
            <td colspan="4" style="text-align: center; border: none;">
                <span style="display: block; ">DNI: {{ $datos->Paciente->NroDocumento }}</span>
            </td>

            {{-- Espacio debajo de huella gestante --}}
            <td colspan="2" style="border: none;"></td>

            {{-- DNI del acompañante --}}
            <td colspan="4" style="text-align: center; border: none;">
                <span style="display: block; ">DNI: __________________</span>
            </td>

            {{-- Espacio debajo de huella acompañante --}}
            <td colspan="2" style="border: none;"></td>
        </tr>
    </table>



</body>

</html>
