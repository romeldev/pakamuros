<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

</head>
<table border="1" style="border-collapse: collapse; width: 100%; font-size: 10pt;">


    <tr style="height: 10px;">
        <td colspan="4" style="border: 1px solid black; padding: 1px; text-align: left;">
            <img src="{{ imgInline('fua/logo.png') }}" alt="" width="300px">
        </td>
        <td colspan="8" class="bbr bold dark table-header">DIABETES FICHA DE SEGUIMIENTO </td>
    </tr>
    <tr>
        <td colspan="4" class="bbr bold dark table-header">Establecimiento</td>
        <td colspan="4" class="bbr bold dark table-header"> N° H.C</td>
        <td colspan="4" class="bbr bold dark table-header"> N° de Ficha</td>
    </tr>
    @foreach ($records as $record)
        <tr>
            <td colspan="4" class="bbrl">{{ $record->EESS }}</td>
            <td colspan="4" class="bbr">{{ $record->NroDocumento }}</td>
            <td colspan="4" class="bbr"></td>
        </tr>
    @endforeach
    <tr>
        <td colspan="12" class="bbr bold dark table-header">I. Datos del Paciente</td>
    </tr>
    <tr>
        <td colspan="4" class="bbr bold dark table-header">Ap. Paterno</td>
        <td colspan="4" class="bbr bold dark table-header">Ap. Materno</td>
        <td colspan="4" class="bbr bold dark table-header"> Nombres</td>
    </tr>
    @foreach ($records as $record)
        <tr>
            <td colspan="4" class="bbrl">{{ $record->ApellidoPaterno }}</td>
            <td colspan="4" class="bbr">{{ $record->ApellidoMaterno }}</td>
            <td colspan="4" class="bbr">{{ $record->PrimerNombre }} @if ($record->SegundoNombre)
                    {{ $record->SegundoNombre }}
                @endif
            </td>
        </tr>
    @endforeach
    <tr>
        <td colspan="2" class="bbrl bold dark table-header">SEXO</td>
        <td colspan="2" class="bbr bold dark table-header">FECHA</td>
        <td colspan="2" class="bbr bold dark table-header">DIA</td>
        <td colspan="2" class="bbr bold dark table-header">MES</td>
        <td colspan="2" class="bbr bold dark table-header">AÑO</td>
        <td colspan="2" class="bbr bold dark table-header">Edad</td>
    </tr>
    <tr>
        <td colspan="2" class="bbr bold dark table-header">MASCULINO</td>
        <td colspan="1" class="bbr">
            @if ($record->Descripcion == 'Masculino')
                X
            @else
                &nbsp;
            @endif
        </td>
        <td colspan="1" class="bbr bold dark table-header" rowspan="2">FECHA NACIMIENTO</td>
        <td colspan="2" class="bbr" rowspan="2">{{ $record->DiaNacimiento }}</td>
        <td colspan="2" class="bbr" rowspan="2">{{ $record->MesNacimiento }}</td>
        <td colspan="2" class="bbr" rowspan="2">{{ $record->AnoNacimiento }}</td>
        <td colspan="2" class="bbr" rowspan="2">{{ $record->Edad }}</td>
    </tr>
    <tr>
        <td colspan="2" class="bbr bold dark table-header">FEMENINO</td>
        <td colspan="1" class="bbr">
            @if ($record->Descripcion == 'Femenino')
                X
            @else
                &nbsp;
            @endif
        </td>
    </tr>
    <tr>
        <td colspan="4" class="bbr bold dark table-header">TDI</td>
        <td colspan="8" class="bbr bold dark table-header">N° DOCUMENTO DE IDENTIDAD</td>
    </tr>
    <tr>
        <td colspan="4" class="bbr">{{ $record->NombreDoc }}</td>
        <td colspan="8" class="bbr">{{ $record->NroDocumento }}</td>
    </tr>
    <tr>
        <td colspan="4" class="bbr bold dark table-header">GRADO DE INSTRUCCIÓN</td>
        <td colspan="4" class="bbr bold dark table-header">ETNIA</td>
        <td colspan="4" class="bbr bold dark table-header">IDIOMA</td>
    </tr>
    <tr>
        <td colspan="4" class="bbrl">{{ $record->GradoI }}</td>
        <td colspan="4" class="bbr">{{ $record->desetni }}</td>
        <td colspan="4" class="bbr">{{ $record->Lengua }}</td>
    </tr>
    <tr>
        <td colspan="3" class="bbr bold dark table-header">PAIS</td>
        <td colspan="3" class="bbr bold dark table-header">DEPARTAMENTO</td>
        <td colspan="3" class="bbr bold dark table-header">PROVINCIA</td>
        <td colspan="3" class="bbr bold dark table-header">DISTRITO</td>
    </tr>
    <tr>
        <td colspan="3" class="bbrl">{{ $record->NombrePais }}</td>
        <td colspan="3" class="bbr">{{ $record->NombreDep }}</td>
        <td colspan="3" class="bbr">{{ $record->NombreProv }}</td>
        <td colspan="3" class="bbr">{{ $record->NombreDis }}</td>
    </tr>
    <tr>
        <td colspan="3" class="bbr bold dark table-header">PAIS</td>
        <td colspan="3" class="bbr bold dark table-header">DEPARTAMENTO</td>
        <td colspan="3" class="bbr bold dark table-header">PROVINCIA</td>
        <td colspan="3" class="bbr bold dark table-header">DISTRITO</td>
    </tr>
    <tr>
        <td colspan="3" class="bbrl">{{ $record->PaisDom }}</td>
        <td colspan="3" class="bbr">{{ $record->DepartamentoDom }}</td>
        <td colspan="3" class="bbr">{{ $record->ProvinciaDom }}</td>
        <td colspan="3" class="bbr">{{ $record->DistritoDom }}</td>
    </tr>
    <tr>
        <td colspan="4" class="bbr bold dark table-header">DIRECCIÓN</td>
        <td colspan="4" class="bbr bold dark table-header">TELEFONO FIJO</td>
        <td colspan="4" class="bbr bold dark table-header">CELULAR</td>
    </tr>
    <tr>
        <td colspan="4" class="bbrl">{{ $record->DireccionDomicilio }}</td>
        <td colspan="4" class="bbr"></td>
        <td colspan="4" class="bbr">{{ $record->Telefono }}</td>
    </tr>
    <tr>
        <td colspan="12" class="bbr bold dark table-header">TIPO DE SEGURO DE SALUD</td>

    </tr>
  
    <tr>
        <td colspan="12" class="bbr">{{ $record->TipoSeguro }}</td>
    </tr>

    <tr>
        <td colspan="2" class="bbr bold dark table-header">II. Fecha de Captación</td>
        <td colspan="2" class="bbr bold dark"></td>
        <td colspan="8" class="bbr bold dark table-header"> III. Datos de Laboratorio </td>

    </tr>

    <tr>
        <td colspan="4" class="bbr bold dark  "
            style="text-align: left; padding-left: 10px;  background-color: #f0f0f0;">
            <strong>Edad (al diagnóstico de diabetes)</strong>
            <input type="text" style="width: 60px;" value="{{ $record->NombreEstCaso }}">
            <!-- Texto dentro del casillero -->
            <br>
            <strong>Tipo de diabetes:</strong>
            <ul class="custom-list">
                <li>{{ $record->NombreEstCaso }}</li>
            </ul>
        </td>

    </tr>
    

    <td colspan="8" rowspan="5" class="bbr bold dark">
        <table>
            <tr>
                <td style="text-align: left; padding-left: 10px;">Gilcemia (ayunas)</td>
                <td><input type="text" style="width: 60px;"></td>
                <td class="medidas-style">mg/dL</td>
            </tr>
            <tr>
                <td style="text-align: left; padding-left: 10px;">Gilcemia Post Prandial</td>
                <td><input type="text" style="width: 60px;"></td>
                <td class="medidas-style">mg/dL</td>
            </tr>
            <tr>
                <td style="text-align: left; padding-left: 10px;">TTG (2 horas)</td>
                <td><input type="text" style="width: 60px;"></td>
                <td class="medidas-style">mg/dL</td>
            </tr>
            <tr>
                <td style="text-align: left; padding-left: 10px;">Hemoglobina Glicosilada</td>
                <td><input type="text" style="width: 60px;"></td>
                <td class="medidas-style">%</td>
            </tr>
            <tr>
                <td style="text-align: left; padding-left: 10px;">Microalbuminuria</td>
                <td><input type="text" style="width: 60px;"></td>
                <td class="medidas-style">mg/24 horas</td>
            </tr>
            <tr>
                <td style="text-align: left; padding-left: 10px;">Proteinuria (24 h)</td>
                <td><input type="text" style="width: 60px;"></td>
                <td class="medidas-style">g/24 horas</td>
            </tr>
            <tr>
                <td style="text-align: left; padding-left: 10px;">Colesterol LDL</td>
                <td><input type="text" style="width: 60px;"></td>
                <td class="medidas-style"> g/24 horas</td>
            </tr>
            <tr>
                <td style="text-align: left; padding-left: 10px;">Colesterol Total </td>
                <td><input type="text" style="width: 60px;"></td>
                <td class="medidas-style">mg/dL</td>
            </tr>
            <tr>
                <td style="text-align: left; padding-left: 10px;">Triglicéridos </td>
                <td><input type="text" style="width: 60px;"></td>
                <td class="medidas-style">mg/dL</td>
            </tr>
            <tr>
                <td style="text-align: left; padding-left: 10px;">Colesterol HDL </td>
                <td><input type="text" style="width: 60px;"></td>
                <td class="medidas-style">mg/dL</td>
            </tr>
            <tr>
                <td style="text-align: left; padding-left: 10px;">Creatinina sérica </td>
                <td><input type="text" style="width: 60px;"></td>
                <td class="medidas-style"> mg/dL</td>
            </tr>
            <tr>
                <td style="text-align: left; padding-left: 10px;">Cociente albúminacreatinina </td>
                <td><input type="text" style="width: 60px;"></td>
                <td class="medidas-style">mg albúmina/gramo de creatinuria</td>

            </tr>

            <tr>

                <td class="general-style">Estado del caso al momento de la consulta</td>
            </tr>
            <tr>
                <td class="custom-list">
                    <ul class="custom-list">
                        <li>{{ $record->NombreEstCaso }}</li>
                    </ul>
                </td>
            </tr>

        </table>
    </td>
    

    <tr>
        <td colspan="4" class="bbr bold dark " style="border: 1px solid black;   text-align: center;">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="text-align: left; padding-left: 10px;">Peso corporal</td>
                    <td><input type="text" style="width: 60px;"></td>
                    <td class="medidass-style">Kg</td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;">Talla</td>
                    <td><input type="text" style="width: 60px;"></td>
                    <td class="medidass-style">m</td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;">Perímetro de cintura</td>
                    <td><input type="text" style="width: 60px;"></td>
                    <td class="medidass-style">cm</td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;">PA sistólica</td>
                    <td><input type="text" style="width: 60px;"></td>
                    <td class="medidass-style"> mm Hg</td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;  ">PA diastólica</td>
                    <td><input type="text" style="width: 60px;"></td>
                    <td class="medidass-style"> mm Hg</td>
                </tr>

                <tr>
                    <td style="text-align: left; padding-left: 10px;"><strong>Número de consultas (últimos 12
                            meses)</strong></td>
                    <td>
                        <input type="text" style="width: 60px;" value="{{ $record->NombreEstCaso }}">
                        <!-- Texto dentro del casillero -->
                    </td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;"><strong>Número de hospitalizaciones (últimos 12
                            meses)</strong></td>
                    <td>
                        <input type="text" style="width: 60px;" value="{{ $record->NombreEstCaso }}">
                        <!-- Texto dentro del casillero -->
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    {{-- <tr>
        <td colspan="12" class="bbr bold dark table-header">II. Fecha de Captación</td>
        
    </tr>
  --}}


</table>
<style>
    td {
        text-align: center;

        /* padding-left: 10px;
        font-size: 10px; */
    }

    .table-header {
        border: 1px solid black;
        font-weight: bold;
        background-color: #f0f0f0;
        text-align: center;
    }

    .general-style {
        display: flex !important;
        /* Usa flexbox para el centrado */
        font-weight: bold !important;
        height: 100% !important;
        padding-left: 10px;
        white-space: nowrap;
        /* Evita que el texto se divida en varias líneas */
    }

    .generalcaptacion-style {
        font-weight: bold !important;
    }

    .medidas-style {

        text-align: left;

    }

    .medidass-style {

        text-align: left;
        /* white-space: nowrap !important;   */
        padding-right: 20px;
        white-space: normal;
        /* Permite que el texto se divida en varias líneas */
        word-wrap: break-word;
        /* Divide palabras largas si es necesario */


    }

    .custom-list {
        list-style-type: none;
        padding: 0;
        margin: 0;
        padding-right: 150px;
    }

    .custom-list li::before {
        content: "• ";
        color: black;
        /* Personaliza el color del punto */
        font-size: 16px;
        /* Ajusta el tamaño del punto */
        padding-left: 10px;
    }
</style>
