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
    <p>Yo, <strong class="cqx_csnmt_dotted ">{{ $datos->Paciente->ApellidosNombres }}</strong> de <strong
            class="cqx_csnmt_dotted ">{{ $datos->EdadText }}</strong>
        de edad, habiendo recibido consejería e información del VIH, la prueba de ELISA/ PRUEBA RAPIDA,
        en pleno uso de mis facultades mentales, autorizo se me tome la muestra de sangre para el despistaje de VIH y
        SIDA,me comprometo a regresar para recibir la consejería Post- Test y mis resultados.
    </p>



    {{-- <table style="border: none; border-collapse: collapse; width: 100%; ">
        <tr>
            <td colspan="4" style="text-align: left; border: none; padding-top: 20px;">
                <div class="huella" style="margin-left: 5px; ">HUELLA</div>
            </td>
                 <td colspan="4" style="text-align: left; border: none; padding-top: 20px; padding-right: 300px;" >
                  <p> Fecha:<strong class="cqx_csnmt_dotted">{{ \Illuminate\Support\Carbon::now()->format('d-m-Y') }}</strong></p>
            </td>
        </tr>
    </table> --}}
 <table style="border: none; border-collapse: collapse; width: 100%;">
    <tr>
        <!-- HUELLA -->
        <td colspan="6" style="text-align: left; border: none; padding-top: 20px;">
            <div class="huella" style="margin-left: 15px;">Huella</div> 
        </td>
         <p style="margin: 0;">Fecha: <strong class="cqx_csnmt_dotted">{{ \Illuminate\Support\Carbon::now()->format('d-m-Y') }}</strong></p>

        <!-- FECHA ACTUAL -->
        {{-- <td colspan="6" style="text-align: left; border: none; padding-top: 20px;">
           
        </td> --}}
    </tr>

    {{-- <tr>
        <!-- Texto Huella Digital -->
        <td colspan="6" style="text-align: left; border: none; ">
            <p style="margin: 0;">Huella Digital</p>
        </td>
        <td colspan="6" style="border: none;"></td>
    </tr> --}}

    <tr>
        <!-- Firma del Paciente -->
        <td colspan="6" style="text-align: right; border: none; ">
            <div style="border-top: 1px solid #000; width: 30%; margin-left: auto;"></div>
            <p style="margin: 4px 0 2px 0; font-weight: bold;">Firma del paciente</p>
        </td>

        <!-- Firma del Consejero -->
        <td colspan="6" style="text-align: right; border: none; ">
            <div style="border-top: 1px solid #000; width: 60%; margin-left: 150px;"></div>
            <p style="margin: 4px 0 2px 0; font-weight: bold;">Firma y sello del consejero</p>
        </td>
    </tr>

    <tr>
        <!-- DNI del Paciente -->
        <td colspan="6" style="text-align: right; border: none; padding-top: 0;">
            <p style="margin: 0;">DNI: <strong>{{ $datos->Paciente->NroDocumento ?? '__________' }}</strong></p>
        </td>

        <!-- Espacio para otro dato del consejero -->
        <td colspan="6" style="text-align: right; border: none;"></td>
    </tr>

    <tr>
        <!-- Fecha de Nacimiento del Paciente -->
        <td colspan="6" style="text-align: right; border: none; padding-top: 0;">
            <p style="margin: 0;">Fecha de Nacimiento:
                <strong>{{ \Illuminate\Support\Carbon::parse($datos->Paciente->FecNacimiento)->format('d-m-Y') ?? '__________' }}</strong>
            </p>
        </td>

        <!-- Espacio vacío o para otro dato -->
        <td colspan="6" style="border: none;"></td>
    </tr>
</table>



</body>

</html>
