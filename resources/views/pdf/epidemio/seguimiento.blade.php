<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

</head>
<table border="1" style="border-collapse: collapse; width: 100%; font-size: 10pt; ">


    <tr style="height: 10px;">
        <td colspan="4" style="border: 1px solid black; padding: 1px; text-align: left;">
            <img src="{{ imgInline('fua/logo.png') }}" alt="" width="300px">
        </td>
        <td colspan="8" class="bbr bold dark table-header titulo">DIABETES FICHA DE SEGUIMIENTO </td>
    </tr>
    <tr>
        <td colspan="4" class="bbr bold dark table-header titulo">Establecimiento</td>
        <td colspan="4" class="bbr bold dark table-header titulo"> N° H.C</td>
        <td colspan="4" class="bbr bold dark table-header titulo"> N° de Ficha</td>
    </tr>
    @foreach ($records as $record)
        <tr>
            <td colspan="4" class="bbrl contenido">{{ $record->EESS }}</td>
            <td colspan="4" class="bbr contenido">{{ $record->NroDocumento }}</td>
            <td colspan="4" class="bbr contenido"></td>
        </tr>
    @endforeach
    <tr>
        <td colspan="12" class="bbr bold dark table-header titulo">I. Datos del Paciente</td>
    </tr>
    <tr>
        <td colspan="4" class="bbr bold dark table-header titulo">Ap. Paterno</td>
        <td colspan="4" class="bbr bold dark table-header titulo">Ap. Materno</td>
        <td colspan="4" class="bbr bold dark table-header titulo"> Nombres</td>
    </tr>
    @foreach ($records as $record)
        <tr>
            <td colspan="4" class="bbrl contenido">{{ $record->ApellidoPaterno }}</td>
            <td colspan="4" class="bbr contenido">{{ $record->ApellidoMaterno }}</td>
            <td colspan="4" class="bbr contenido">{{ $record->PrimerNombre }} @if ($record->SegundoNombre)
                    {{ $record->SegundoNombre }}
                @endif
            </td>
        </tr>
    @endforeach
    <tr>
        <td colspan="2" class="bbrl bold dark table-header titulo">SEXO</td>
        <td colspan="2" class="bbr bold dark table-header titulo">FECHA</td>
        <td colspan="2" class="bbr bold dark table-header titulo">DIA</td>
        <td colspan="2" class="bbr bold dark table-header titulo">MES</td>
        <td colspan="2" class="bbr bold dark table-header titulo">AÑO</td>
        <td colspan="2" class="bbr bold dark table-header titulo">Edad</td>
    </tr>
    <tr>
        <td colspan="2" class="bbr bold dark table-header titulo">MASCULINO</td>
        <td colspan="1" class="bbr contenido">
            @if ($record->Descripcion == 'Masculino')
                X
            @else
                &nbsp;
            @endif
        </td>
        <td colspan="1" class="bbr bold dark table-header titulo" rowspan="2">FECHA NACIMIENTO</td>
        <td colspan="2" class="bbr contenido" rowspan="2">{{ $record->DiaNacimiento }}</td>
        <td colspan="2" class="bbr contenido" rowspan="2">{{ $record->MesNacimiento }}</td>
        <td colspan="2" class="bbr contenido" rowspan="2">{{ $record->AnoNacimiento }}</td>
        <td colspan="2" class="bbr contenido" rowspan="2">{{ $record->Edad }}</td>
    </tr>
    <tr>
        <td colspan="2" class="bbr bold dark table-header contenido">FEMENINO</td>
        <td colspan="1" class="bbr contenido">
            @if ($record->Descripcion == 'Femenino')
                X
            @else
                &nbsp;
            @endif
        </td>
    </tr>
    <tr>
        <td colspan="4" class="bbr bold dark table-header titulo">TDI</td>
        <td colspan="8" class="bbr bold dark table-header titulo">N° DOCUMENTO DE IDENTIDAD</td>
    </tr>
    <tr>
        <td colspan="4" class="bbr contenido">{{ $record->NombreDoc }}</td>
        <td colspan="8" class="bbr contenido">{{ $record->NroDocumento }}</td>
    </tr>
    <tr>
        <td colspan="4" class="bbr bold dark table-header titulo">GRADO DE INSTRUCCIÓN</td>
        <td colspan="4" class="bbr bold dark table-header titulo">ETNIA</td>
        <td colspan="4" class="bbr bold dark table-header titulo">IDIOMA</td>
    </tr>
    <tr>
        <td colspan="4" class="bbrl contenido">{{ $record->GradoI }}</td>
        <td colspan="4" class="bbr contenido">{{ $record->desetni }}</td>
        <td colspan="4" class="bbr contenido">{{ $record->Lengua }}</td>
    </tr>
    <tr>
        <td colspan="3" class="bbr bold dark table-header titulo">PAIS</td>
        <td colspan="3" class="bbr bold dark table-header titulo">DEPARTAMENTO</td>
        <td colspan="3" class="bbr bold dark table-header titulo">PROVINCIA</td>
        <td colspan="3" class="bbr bold dark table-header titulo">DISTRITO</td>
    </tr>
    <tr>
        <td colspan="3" class="bbrl contenido">{{ $record->NombrePais }}</td>
        <td colspan="3" class="bbr contenido">{{ $record->NombreDep }}</td>
        <td colspan="3" class="bbr contenido">{{ $record->NombreProv }}</td>
        <td colspan="3" class="bbr contenido">{{ $record->NombreDis }}</td>
    </tr>
    <tr>
        <td colspan="3" class="bbr bold dark table-header titulo">PAIS</td>
        <td colspan="3" class="bbr bold dark table-header titulo">DEPARTAMENTO</td>
        <td colspan="3" class="bbr bold dark table-header titulo">PROVINCIA</td>
        <td colspan="3" class="bbr bold dark table-header titulo">DISTRITO</td>
    </tr>
    <tr>
        <td colspan="3" class="bbrl contenido">{{ $record->PaisDom }}</td>
        <td colspan="3" class="bbr contenido">{{ $record->DepartamentoDom }}</td>
        <td colspan="3" class="bbr contenido">{{ $record->ProvinciaDom }}</td>
        <td colspan="3" class="bbr contenido">{{ $record->DistritoDom }}</td>
    </tr>
    <tr>
        <td colspan="4" class="bbr bold dark table-header titulo">DIRECCIÓN</td>
        <td colspan="4" class="bbr bold dark table-header titulo">TELEFONO FIJO</td>
        <td colspan="4" class="bbr bold dark table-header titulo">CELULAR</td>
    </tr>
    <tr>
        <td colspan="4" class="bbrl contenido">{{ $record->DireccionDomicilio }}</td>
        <td colspan="4" class="bbr contenido"></td>
        <td colspan="4" class="bbr contenido">{{ $record->Telefono }}</td>
    </tr>
    <tr>
        <td colspan="12" class="bbr bold dark table-header titulo">TIPO DE SEGURO DE SALUD</td>

    </tr>
    <tr>
        <td colspan="12" class="bbr contenido">{{ $record->TipoSeguro }}</td>
    </tr>

    <!-- Fila para IV. Comorbilidad, V. Complicaciones, VI. Tratamiento y VII. Resultados -->
    <tr>
        <td colspan="3" class="bbr bold dark table-header titulo">II. Fecha de Catación</td>
        <td colspan="3" style="font-size: 20px;">{{ $record->FechaCaptacion }}</td>
        <td colspan="6" class="bbr bold dark table-header titulo">III. Datos de Laboratorio</td>
    </tr>
    <!-- Fila para contenido de IV. Comorbilidad y V. Complicaciones -->
    <tr>
        <td colspan="6" class="bbr bold dark"
            style="text-align: left; padding-left: 10px; background-color: #f0f0f0;">
            <!-- Contenido de Comorbilidad -->
            <strong class="complicaciones">Edad (al diagnóstico de diabetes)</strong>
            <input type="text" class="casilleroD" value="{{ $record->TiempoEnfAnios }}">
            <br>
            <strong class="complicaciones">Tipo de diabetes:</strong>
            <ul class="custom-list">
                <li style="font-size: 22px">{{ $record->TipoDiab }}</li>
            </ul>
        </td>

        <td colspan="6" rowspan="2" class="general-style">

            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td class="contenidocasillero"> Gilcemia (ayunas)</td>
                    <td><input type="text" class="casilleroD" value="{{ $record->Glicemia }}"></td>
                    <td class="medidas-style contenido">mg/dL</td>
                </tr>
                <tr>
                    <td class="contenidocasillero">Gilcemia Post Prandial</td>
                    <td><input type="text" class="casilleroD" value="{{ $record->GlicemiaPostPrandial }}"></td>
                    <td class="medidas-style contenido">mg/dL</td>
                </tr>
                <tr>
                    <td class="contenidocasillero">TTG (2 horas)</td>
                    <td><input type="text" class="casilleroD" value="{{ $record->TTG }}"></td>
                    <td class="medidas-style contenido">mg/dL</td>
                </tr>
                <tr>
                    <td class="contenidocasillero">Hemoglobina Glicosilada</td>
                    <td><input type="text" class="casilleroD" value="{{ $record->HemoGlicolisada }}"></td>
                    <td class="medidas-style contenido">%</td>
                </tr>
                <tr>
                    <td class="contenidocasillero">Microalbuminuria</td>
                    <td><input type="text" class="casilleroD" value="{{ $record->Microalbuminuria }}"></td>
                    <td class="medidas-style contenido">mg/24 horas</td>
                </tr>
                <tr>
                    <td class="contenidocasillero">Proteinuria (24 h)</td>
                    <td><input type="text" class="casilleroD" value="{{ $record->Proteinuria }}"></td>
                    <td class="medidas-style contenido">g/24 horas</td>
                </tr>
                <tr>
                    <td class="contenidocasillero">Colesterol LDL</td>
                    <td><input type="text" class="casilleroD" value="{{ $record->ColesterolLDL }}"></td>
                    <td class="medidas-style contenido"> g/24 horas</td>
                </tr>
                <tr>
                    <td class="contenidocasillero">Colesterol Total </td>
                    <td><input type="text" class="casilleroD" value="{{ $record->ColesterolTotal }}"></td>
                    <td class="medidas-style contenido">mg/dL</td>
                </tr>
                <tr>
                    <td class="contenidocasillero">Triglicéridos </td>
                    <td><input type="text" class="casilleroD" value="{{ $record->Trigliceridos }}"></td>
                    <td class="medidas-style contenido">mg/dL</td>
                </tr>
                <tr>
                    <td class="contenidocasillero">Colesterol HDL </td>
                    <td><input type="text" class="casilleroD" value="{{ $record->ColesterolHDL }}"></td>
                    <td class="medidas-style contenido">mg/dL</td>
                </tr>
                <tr>
                    <td class="contenidocasillero">Creatinina sérica </td>
                    <td><input type="text" class="casilleroD" value="{{ $record->CreatininaSerica }}"></td>
                    <td class="medidas-style contenido"> mg/dL</td>
                </tr>
                <tr>
                    <td class="contenidocasillero">Cociente albúminacreatinina </td>
                    <td><input type="text" class="casilleroD"></td>
                    <td class="medidas-style contenido">mg albúmina/gramo de creatinuria</td>
                </tr>
                <tr>
                    <td class="general-style complicaciones"
                        style="text-align: left; vertical-align: top; line-height: 1.5;">
                        Estado del caso al momento de la consulta<br>
                        <span style="font-weight: normal;">• {{ $record->estadosCasos }}</span>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    <tr>
        <td colspan="6" class="bbr bold dark" style="border: 1px solid black;">
            <!-- Tabla de datos de laboratorio -->
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td class="contenidocasillero"> Peso corporal</td>
                    <td><input type="text" class="casilleroD" value="{{ $record->Peso }}"></td>
                    <td class="medidass-style contenido">Kg</td>
                </tr>
                <tr>
                    <td class="contenidocasillero"> Talla</td>
                    <td><input type="text" class="casilleroD" value="{{ $record->Talla }}"></td>
                    <td class="medidass-style contenido">m</td>
                </tr>
                <tr>
                    <td class="contenidocasillero"> Perímetro de cintura</td>
                    <td><input type="text" class="casilleroD" value="{{ $record->PerimetroCintura }}"></td>
                    <td class="medidass-style contenido">cm</td>
                </tr>
                <tr>
                    <td class="contenidocasillero"> PA sistólica</td>
                    <td><input type="text" class="casilleroD"></td>
                    <td class="medidass-style contenido"> mm Hg</td>
                </tr>
                <tr>
                    <td class="contenidocasillero"> PA diastólica</td>
                    <td><input type="text" class="casilleroD"></td>
                    <td class="medidass-style contenido"> mm Hg</td>
                </tr>

                <tr>
                    <td style="text-align: left; padding-left: 10px; font-size: 22px"><strong>Número de consultas
                            (últimos 12
                            meses)</strong></td>
                    <td>
                        <input type="text" class="casilleroD" value="{{ $record->NroConsultas }}">
                        <!-- Texto dentro del casillero -->
                    </td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px; font-size: 22px"><strong>Número de
                            hospitalizaciones (últimos 12
                            meses)</strong></td>
                    <td>
                        <input type="text" class="casilleroD" value="{{ $record->NroHospi }}">
                        <!-- Texto dentro del casillero -->
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    <!-- Fila para IV. Comorbilidad, V. Complicaciones, VI. Tratamiento y VII. Resultados -->
    <tr>
        <td colspan="6" class="bbr bold dark table-header titulo">IV. Comorbilidad</td>
        <td colspan="6" class="bbr bold dark table-header titulo">V. Complicaciones</td>
    </tr>
    <!-- Fila para contenido de IV. Comorbilidad y V. Complicaciones -->
    <tr>
        <td colspan="6" class="bbr bold dark"
            style="text-align: left; padding-left: 10px; border: 1px solid black; ">

            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td class="contenidocasillero">• Hipertensión arterial</td>
                    <td style="padding-right: 200px; ">
                        <input type="text" class="casilleroD"
                            value="{{ $record->HipertensionArt == 1 ? 'X' : '' }}">
                    </td>
                </tr>
                <tr>
                    <td class="contenidocasillero"> • Hipertensión obesidad</td>
                    <td style="padding-right: 200px; "><input type="text" class="casilleroD"
                            value="{{ $record->Obesidad == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td class="contenidocasillero"> • Dislipidemia</td>
                    <td style="padding-right: 200px; "><input type="text" class="casilleroD"
                            value="{{ $record->Dislipidemia == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td class="contenidocasillero"> • Anemia</td>
                    <td style="padding-right: 200px; "><input type="text" class="casilleroD"
                            value="{{ $record->Anemia == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td class="contenidocasillero"> • Higado graso</td>
                    <td style="padding-right: 200px; "><input type="text" class="casilleroD"
                            value="{{ $record->HigadoGraso == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td class="contenidocasillero"> • Enf. Tiroidea</td>
                    <td style="padding-right: 200px;"><input type="text" class="casilleroD"
                            value="{{ $record->EnfTiroidea == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td class="contenidocasillero"> • Tuberculosis</td>
                    <td style="padding-right: 200px; "><input type="text" class="casilleroD"
                            value="{{ $record->Tuberculosis == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td class="contenidocasillero">• Fuma actualmente</td>
                    <td style="padding-right: 200px; "><input type="text" class="casilleroD"
                            value="{{ $record->Tabaquismo == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td class="contenidocasillero">• Cáncer</td>
                    <td style="padding-right: 200px; "><input type="text" class="casilleroD"
                            value="{{ $record->Cancer == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td class="contenidocasillero">• Tipo de Cáncer</td>
                    <td style="padding-right: 200px; "><input type="text" class="casilleroD"></td>
                </tr>
                <tr>
                    <td style="text-align: left; vertical-align: top; font-size: 22px; padding-left: 10px; ">
                        • Otra: <br>
                        <span
                            style=" text-transform: capitalize;  border-bottom: 1.5px solid #000; padding-left: 20px; font-size: 22px">
                            {{ ucfirst(strtolower($record->OtraComorbilidad)) }}
                        </span>
                    </td>
                </tr>
            </table><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
        </td>

        <td colspan="6" class="bbr bold dark"
            style="text-align: left; padding-left: 10px; border: 1px solid black;">

            <strong class="complicaciones">El caso fue evaluado?</strong>

            <ul class="custom-list">

                <li class="complicaciones">
                    {{ $record->Evaluado == 1 ? ' Si' : 'No' }}
                </li>
            </ul>
            <strong class="complicaciones">Complicación(es) detectada(s) en la evaluación</strong>

            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td class="complicaciones"> • Polineuropatía</td>
                    <td style="padding-right: 100px; "><input type="text" class="casilleroD"></td>
                </tr>
                <tr>
                    <td class="complicaciones"> • Retinopatía no proliferativ</td>
                    <td style="padding-right: 100px; "><input type="text" class="casilleroD"
                            value="{{ $record->NoProliferativa == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td class="complicaciones"> • Retinopatía proliferativa</td>
                    <td style="padding-right: 100px; "><input type="text" class="casilleroD"
                            value="{{ $record->NoProliferativa == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td class="complicaciones"> • Pie diabético (s/amputaci)</td>
                    <td style="padding-right: 100px; "><input type="text" class="casilleroD"
                            value="{{ $record->SinAmputacion == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td class="complicaciones"> • Pie diabético (c/amputación)</td>
                    <td style="padding-right: 100px; "><input type="text" class="casilleroD"
                            value="{{ $record->ConAmputacion == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td class="complicaciones"> • Episodios de hipoglicemia (últimos 6 meses)</td>
                    <td style="padding-right: 100px; "><input type="text" class="casilleroD"
                            value="{{ $record->Hipoglicemia == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td class="complicaciones"> • Cetoacidosis</td>
                    <td style="padding-right: 100px; "><input type="text" class="casilleroD"></td>
                </tr>
                <tr>
                    <td class="complicaciones">• Nefropatía diabética</td>
                    <td style="padding-right: 100px; "><input type="text" class="casilleroD"
                            value="{{ $record->Nefropatia == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td class="complicaciones">• Enf. Isquémica corazón</td>
                    <td style="padding-right: 100px; "><input type="text" class="casilleroD"
                            value="{{ $record->EnfIsquemica == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td class="complicaciones">• Enf. Cerebrovascular</td>
                    <td style="padding-right: 100px; "><input type="text" class="casilleroD"
                            value="{{ $record->EnfCerebroVascular == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td class="complicaciones">• Enf. Arterial periférica</td>
                    <td style="padding-right: 100px; "><input type="text" class="casilleroD"
                            value="{{ $record->EnfArterial == 1 ? 'X' : '' }}"></td>
                </tr>

            </table><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
        </td>
    </tr>

    <!-- Fila para VI. Tratamiento y VII. Resultados -->
    <tr>
        <td colspan="6" class="bbr bold dark table-header titulo">VI. Tratamiento</td>
        <td colspan="6" class="bbr bold dark table-header titulo">VII. Resultados</td>
    </tr>
    <!-- Fila para contenido de VI. Tratamiento y VII. Resultados -->
    <tr>
        <td colspan="6" class="bbr bold dark"
            style="text-align: left; padding-left: 10px; border: 1px solid black;">
            <!-- Contenido de Tratamiento -->
            <strong class="complicaciones">Tratamiento Medicamentoso</strong><br>
            <ul class="custom-list">

                <li class="complicaciones">
                    {{ $record->TratamientoNoMed == 1 ? ' Si' : 'No' }}
                </li>
            </ul>
            <span class="complicaciones">Tipo de Medicamento (seleccione una o mas) </span>


            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td class="complicaciones"> 1. Metformina</td>
                    <td><input type="text" class="casilleroD" value="{{ $record->Metformina == 1 ? 'X' : '' }}">
                    </td>
                </tr>
                <tr>
                    <td class="complicaciones"> 2. Sulfonilureas (Glibenclamida, Glicazida, Glimepirida)</td>
                    <td><input type="text" class="casilleroD"
                            value="{{ $record->Sulfolinurea == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td class="complicaciones"> 3. Inhibidores DPP-4 (Linagliptina, Sitagliptina, Vildagliptina,
                        Saxagliptina)</td>
                    <td><input type="text" class="casilleroD"
                            value="{{ $record->InhibidoresDPP4 == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td class="complicaciones"> 4. Insulinas Humanas (Rápida y NPH)</td>
                    <td><input type="text" class="casilleroD"
                            value="{{ $record->InsulinaHuman == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td class="complicaciones"> 5. Insulinas análoga</td>
                    <td><input type="text" class="casilleroD"
                            value="{{ $record->InsulinaAnalogas == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td class="complicaciones"> 6. Glitazonas: (Pioglitazona)</td>
                    <td><input type="text" class="casilleroD" value="{{ $record->Glitazonas == 1 ? 'X' : '' }}">
                    </td>
                </tr>
                <tr>
                    <td class="complicaciones"> 7. Glifozinas (Empaglifozina, Dapagliflozin)</td>
                    <td><input type="text" class="casilleroD" value="{{ $record->Glifozinas == 1 ? 'X' : '' }}">
                    </td>
                </tr>
                <tr>
                    <td class="complicaciones">8. Agonistas de receptores GLP 1 </td>
                    <td><input type="text" class="casilleroD" value="{{ $record->Agonistas == 1 ? 'X' : '' }}">
                    </td>
                </tr>
                <tr>
                    <td class="complicaciones">9. Otros</td>
                    <td><input type="text" class="casilleroD" value="{{ $record->OtroTratamiento }}">
                </tr>

            </table>
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="text-align: left; padding-right: 20px;">
                        <strong class="complicaciones">Tiempo tratamiento años</strong>
                        <ul class="custom-list">
                            <li class="complicaciones">{{ $record->TiempoAnios }}</li>
                        </ul>
                    </td>
                    <td style="text-align: left;">
                        <strong class="complicaciones">Tiempo tratamiento meses</strong>
                        <ul class="custom-list">
                            <li class="complicaciones"> {{ $record->TiempoMeses }}</li>
                        </ul>
                    </td>
                </tr>
            </table>
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="text-align: left; padding-right: 10px;">
                        <strong class="complicaciones">Recibió educación en diabetes</strong>
                        <ul class="custom-list">
                            <li class="complicaciones">{{ $record->Evaluado == 1 ? ' Si' : 'No' }}</li>
                        </ul>
                    </td>
                    <td style="text-align: left;">
                        <strong class="complicaciones">Cumplimiento del tratamiento</strong>
                        <ul class="custom-list">
                            <li class="complicaciones">-</li>
                        </ul>
                    </td>
                </tr>
            </table>

        </td>
        <td colspan="6" class="bbr bold dark"
            style="text-align: left; padding-left: 10px; border: 1px solid black;">
            <strong class="complicaciones">Insulinas Análogas</strong>

            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td class="complicaciones">De Acción Rápida</td>

                </tr>
                <tr>
                    <td class="complicaciones"> • Lispro</td>
                    <td><input type="text" class="casilleroD"></td>
                </tr>
                <tr>
                    <td class="complicaciones"> • Glulisina</td>
                    <td><input type="text" class="casilleroD"></td>
                </tr>
                <tr>
                    <td class="complicaciones"> • Aspart</td>
                    <td><input type="text" class="casilleroD"></td>
                </tr>
                <tr>
                    <td class="complicaciones"> De Acción Prolongada</td>
                </tr>
                <tr>
                    <td class="complicaciones"> • Degludec</td>
                    <td><input type="text" class="casilleroD"></td>
                </tr>
                <tr>
                    <td class="complicaciones"> • Glargina 100</td>
                    <td><input type="text" class="casilleroD"></td>
                </tr>
                <tr>
                    <td class="complicaciones">• Glargina 300</td>
                    <td><input type="text" class="casilleroD"></td>
                </tr>

                <tr>
                    <td width="30%" style="padding-top: 80px;">
                        <span class="firma">Médico tratante</span>
                    </td>
                    <td width="70%" style="padding-top: 80px;">
                        <span class="firma">CMP</span>
                    </td>
                </tr>

            </table>

        </td>
    </tr>

</table>

<style>
    td {
        text-align: center;

        /* padding-left: 10px;
        font-size: 10px; */
    }

    tr {
        font-size: 30px;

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

    .firma {
        min-width: 220px;
        /* background: red; */
        display: inline-block;
        border-top: 1px solid black;
        margin-top: 100px;
        font-weight: bold;
        margin-bottom: 30px;
        font-size: 22px;
    }

    .complicaciones {

        text-align: left;
        padding-left: 10px;
        font-size: 22px;
    }

    .contenido {

        font-size: 22px;
    }

    .titulo {

        font-size: 25px;
    }

    .casilleroD {
        width: 60px;
        font-size: 22px;
    }

    .contenidocasillero {
        text-align: left;
        padding-left: 10px;
        font-size: 22px
    }
</style>
