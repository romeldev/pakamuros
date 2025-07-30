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
            width: 130px;
            height: 130px;
            border: 1px solid #000;
            display: inline-block;
            vertical-align: middle;
            text-align: center;
            line-height: 200px;
            margin-left: 40px;
        }

        .cqx_csnmt_dotted {
            border-bottom: 2px dotted black;
        }

        .justify-text {
            text-align: justify;
        }
    </style>
    {!! cssInLine('css/oficio.css') !!}
</head>
@php
    $datos = $reportePruebaElisa;
    $paciente = $datos->Paciente;
    $establecimiento = establecimiento();

    // dd($solicitud);

@endphp

<body>
    <h2>
        CONSENTIMIENTO PARA REALIZAR <br>
        <span>PRUEBAS DE ELISA - PRUEBA RAPIDA PARA VIH</span>
    </h2>
    
<table class="justify-text" style="border: none; border-collapse: collapse; width: 100%;">
    <tr>
        <td>
            <p>
                Yo, <strong class="cqx_csnmt_dotted">{{ $datos->Paciente->ApellidosNombres }}</strong> &nbsp;de&nbsp; 
                <strong class="cqx_csnmt_dotted">{{ $datos->EdadText }}</strong> &nbsp;de&nbsp; edad, habiendo recibido consejería e 
                información del VIH, la prueba de ELISA/PRUEBA RÁPIDA, en pleno uso de mis facultades mentales, autorizo que 
                se me tome la muestra de sangre para el despistaje de VIH y SIDA, me comprometo a regresar para recibir 
                la consejería Post-Test y mis resultados.
            </p>
        </td>
    </tr>
</table>

    <table style="border: none; border-collapse: collapse; width: 100%;">
        <tr>
            <!-- HUELLA -->
            <td colspan="6" style="text-align: left; border: none; padding-top: 20px;">
                <div class="huella" style="margin-left: 15px;">Huella</div>
            </td>
            <p style="margin: 0;">Fecha: <strong class="cqx_csnmt_dotted">{{ \Illuminate\Support\Carbon::now()->format('d-m-Y') }}</strong></p>
            <!-- Firma del Paciente -->
            <td colspan="6" style="text-align: center; border: none; padding-top: 60px;">
                <div style="border-top: 1px solid #000; width: 150px; margin: 0 auto;"></div>
                <p style="margin: 4px 0 2px 0;">Firma del paciente</p>
                <p style="margin: 0;">Doc. Ident. N°: {{ $datos->Paciente->NroDocumento ?? '__________' }}</p>
                <p style="margin: 0;">
                    F. Nac.:
                    {{ \Illuminate\Support\Carbon::parse($datos->Paciente->FechaNacimiento)->format('d-m-Y') ?? '__________' }}
                </p>
            </td>
            <td colspan="6" style="text-align: center; border: none; padding-top: 60px;">
                <div style="border-top: 1px solid #000; width: 220px; margin: 0 auto;"></div>
                <p style="margin: 4px 0 2px 0;">Firma y sello del consejero</p>
            </td>
            <!-- Firma del Consejero -->
        </tr>
    </table>
    <br><br>
    <table class="justify-text" style="border: none; border-collapse: collapse; width: 100%;">
        <p style="margin: 0;">
            En situaciones especiales como: niños, personas con trastornos mentales o con incapacidad
            para decidir sobre la realización de la prueba.
        </p>
        <br>
        <tr>
            <!-- Huella -->
            <td colspan="6" style="text-align: left; border: none; padding-top: 30px; vertical-align: top;">
                <div class="huella" style="margin-left: 15px;">Huella</div>
            </td>

            <!-- Firma del Apoderado o Responsable + Doc. Ident. + F. Nac. -->
            <td colspan="6" style="text-align: center; border: none; padding-top: 30px;">
                <p style="margin: 0 0 60px 0;">Preservativos masculinos: ________________________</p>

                <div style="border-top: 1px solid #000; width: 300px; margin: 0 auto;"></div>
                <p style="margin: 4px 0 2px 0;">Firma del apoderado o responsable</p>

                <p style="margin: 0;">Doc. Ident. N°: {{ $datos->Paciente->NroDocumento ?? '__________' }}</p>
                <p style="margin: 0;">
                    F. Nac.:
                    {{ \Illuminate\Support\Carbon::parse($datos->Paciente->FechaNacimiento)->format('d-m-Y') ?? '__________' }}
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
