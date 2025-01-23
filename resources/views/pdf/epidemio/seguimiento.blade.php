<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

</head>
<table border="1" style="border-collapse: collapse; width: 100%; font-size: 10pt; ">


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


    <!-- Fila para IV. Comorbilidad, V. Complicaciones, VI. Tratamiento y VII. Resultados -->
    <tr>
        <td colspan="3" class="bbr bold dark table-header">II. Fecha de Catación</td>
        <td colspan="3" class="bbr bold dark table-header">{{ $record->FechaCaptacion }}</td>
        <td colspan="6" class="bbr bold dark table-header">III. Datos de Laboratorio</td>
    </tr>
    <!-- Fila para contenido de IV. Comorbilidad y V. Complicaciones -->
    <tr>
        <td colspan="6" class="bbr bold dark" style="text-align: left; padding-left: 10px; background-color: #f0f0f0;">
            <!-- Contenido de Comorbilidad -->
            <strong >Edad (al diagnóstico de diabetes)</strong>
            <input type="text" style="width: 60px;" value="{{ $record->TiempoEnfAnios }}">
            <br>
            <strong>Tipo de diabetes:</strong>
            <ul class="custom-list">
                <li>{{ $record->TipoDiab }}</li>
            </ul>

        </td>
        <td colspan="6" rowspan="2" class="general-style">
            
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="text-align: left; padding-left: 10px;">Gilcemia (ayunas)</td>
                    <td ><input type="text" style="width: 30px;"  value="{{ $record->Glicemia }}"></td>
                    <td class="medidas-style">mg/dL</td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;">Gilcemia Post Prandial</td>
                    <td ><input type="text" style="width: 30px;" value="{{ $record->GlicemiaPostPrandial }}"></td>
                    <td class="medidas-style">mg/dL</td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;">TTG (2 horas)</td>
                    <td ><input type="text" style="width: 30px;" value="{{ $record->TTG }}"></td>
                    <td class="medidas-style">mg/dL</td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;">Hemoglobina Glicosilada</td>
                    <td ><input type="text" style="width: 30px;" value="{{ $record->HemoGlicolisada }}"></td>
                    <td class="medidas-style">%</td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;">Microalbuminuria</td>
                    <td ><input type="text" style="width: 30px;" value="{{ $record->Microalbuminuria }}"></td>
                    <td class="medidas-style">mg/24 horas</td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;">Proteinuria (24 h)</td>
                    <td ><input type="text" style="width: 30px;" value="{{ $record->Proteinuria }}"></td>
                    <td class="medidas-style">g/24 horas</td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;">Colesterol LDL</td>
                    <td ><input type="text" style="width: 30px;" value="{{ $record->ColesterolLDL }}"></td>
                    <td class="medidas-style"> g/24 horas</td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;">Colesterol Total </td>
                    <td ><input type="text" style="width: 30px;"  value="{{ $record->ColesterolTotal }}"></td>
                    <td class="medidas-style">mg/dL</td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;">Triglicéridos </td>
                    <td ><input type="text" style="width: 30px;" value="{{ $record->Trigliceridos }}"></td>
                    <td class="medidas-style">mg/dL</td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;">Colesterol HDL </td>
                    <td ><input type="text" style="width: 30px;" value="{{ $record->ColesterolHDL }}"></td>
                    <td class="medidas-style">mg/dL</td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;">Creatinina sérica </td>
                    <td ><input type="text" style="width: 30px;" value="{{ $record->CreatininaSerica }}"></td>
                    <td class="medidas-style"> mg/dL</td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;">Cociente albúminacreatinina </td>
                    <td ><input type="text" style="width: 30px;"></td>
                    <td class="medidas-style">mg albúmina/gramo de creatinuria</td>
                </tr>
    
                <tr>
                    <td class="general-style">Estado del caso al momento de la consulta</td>
                </tr>
          
                <tr>
                    <td class="custom-list">
                        <ul class="custom-list">
                            <li>{{ $record->estadosCasos }}</li>
                        </ul>
                    </td>
                </tr>
                
            </table>
            <!-- Contenido de Complicaciones -->
        
        </td>
    </tr> 
    
    <tr>
        <td colspan="6" class="bbr bold dark"  style="border: 1px solid black;">
            <!-- Tabla de datos de laboratorio -->
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="text-align: left; padding-left: 10px;">Peso corporal</td>
                    <td><input type="text" style="width: 30px;" value="{{ $record->Peso }}"></td>
                    <td class="medidass-style">Kg</td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;">Talla</td>
                    <td><input type="text" style="width: 30px;" value="{{ $record->Talla }}"></td>
                    <td class="medidass-style">m</td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;">Perímetro de cintura</td>
                    <td><input type="text" style="width: 30px;" value="{{ $record->PerimetroCintura }}"></td>
                    <td class="medidass-style">cm</td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;">PA sistólica</td>
                    <td><input type="text" style="width: 30px;"></td>
                    <td class="medidass-style"> mm Hg</td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;  ">PA diastólica</td>
                    <td><input type="text" style="width: 30px;"></td>
                    <td class="medidass-style"> mm Hg</td>
                </tr>

                <tr>
                    <td style="text-align: left; padding-left: 10px;"><strong>Número de consultas (últimos 12
                            meses)</strong></td>
                    <td>
                        <input type="text" style="width: 30px;" value="{{ $record->NroConsultas }}">
                        <!-- Texto dentro del casillero -->
                    </td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;"><strong>Número de hospitalizaciones (últimos 12
                            meses)</strong></td>
                    <td>
                        <input type="text" style="width: 30px;" value="{{ $record->NroHospi }}">
                        <!-- Texto dentro del casillero -->
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    
    <!-- Fila para IV. Comorbilidad, V. Complicaciones, VI. Tratamiento y VII. Resultados -->
    <tr>
        <td colspan="6" class="bbr bold dark table-header">IV. Comorbilidad</td>
        <td colspan="6" class="bbr bold dark table-header">V. Complicaciones</td>
    </tr>
    <!-- Fila para contenido de IV. Comorbilidad y V. Complicaciones -->
    <tr>
        <td colspan="6" class="bbr bold dark" style="text-align: left; padding-left: 10px; border: 1px solid black; ">
         
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="text-align: left; ">• Hipertensión arterial</td>
                    <td style="padding-right: 200px; ">
                        <input type="text" style="width: 20px;"  value="{{ $record->HipertensionArt == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td style="text-align: left; "> • Hipertensión obesidad</td>
                    <td style="padding-right: 200px; "><input type="text" style="width: 20PX;"  value="{{ $record->Obesidad == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td style="text-align: left; "> • Dislipidemia</td>
                    <td style="padding-right: 200px; "><input type="text" style="width: 20PX;" value="{{ $record->Dislipidemia == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td style="text-align: left; "> • Anemia</td>
                    <td style="padding-right: 200px; "><input type="text" style="width: 20PX;" value="{{ $record->Anemia == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td style="text-align: left;   "> • Higado graso</td>
                    <td style="padding-right: 200px; "><input type="text" style="width: 20PX;"  value="{{ $record->HigadoGraso == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td style="text-align: left;   "> • Enf. Tiroidea</td>
                    <td style="padding-right: 200px;"><input type="text" style="width: 20PX;" value="{{ $record->EnfTiroidea == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td style="text-align: left;   "> • Tuberculosis</td>
                    <td style="padding-right: 200px; "><input type="text" style="width: 20PX;" value="{{ $record->Tuberculosis == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td style="text-align: left;   ">• Fuma actualmente</td>
                    <td style="padding-right: 200px; "><input type="text" style="width: 20PX;" value="{{ $record->Tabaquismo == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td style="text-align: left;   ">• Cáncer</td>
                    <td style="padding-right: 200px; "><input type="text" style="width: 20PX;"  value="{{ $record->Cancer == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td style="text-align: left;   ">• Tipo de Cáncer</td>
                    <td style="padding-right: 200px; "><input type="text" style="width: 20PX;"></td>
                </tr>
                {{-- <tr>
                    <td style="text-align: left;   ">• Otra</td>
                    <td><input type="text" style="width: 60px;"  value="{{ $record->OtraComorbilidad }}"></td>
                </tr> --}}
                <tr>
                    <td style="text-align: left;  vertical-align: bottom;">• Otra</td>
                    <td style="border-bottom: 1px solid #000; padding-right: 200px;">
                        <span>{{ $record->OtraComorbilidad }}</span>
                    </td>
                </tr>
               
             
            </table>

        </td>
        <td colspan="6" class="bbr bold dark" style="text-align: left; padding-left: 10px; border: 1px solid black;">

             
            {{-- <tr>
                <td class="general-style">Estado del caso al momento de la consulta</td>
            </tr>
      
            <tr>
                <td class="custom-list">
                    <ul class="custom-list">
                        <li>{{ $record->estadosCasos }}</li>
                    </ul>
                </td>
            </tr> --}}
            <strong>El Caso fue Evaluado?</strong>
           
                <ul class="custom-list">
                   
                    <li>
                        {{ $record->Evaluado == 1 ? ' Si' : 'No' }}
                    </li>
                </ul>
            <strong>Complicación(es) detectada(s) en la evaluación</strong>
 
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td  style="text-align: left; padding-left: 10px;"> • Polineuropatía</td>
                    <td><input type="text" style="width: 20px;"  ></td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;"> • Retinopatía no proliferativ</td>
                    <td><input type="text" style="width: 20px;" value="{{ $record->NoProliferativa == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;"> • Retinopatía proliferativa</td>
                    <td><input type="text" style="width: 20px;" value="{{ $record->NoProliferativa == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;"> • Pie diabético (s/amputaci)</td>
                    <td><input type="text" style="width: 20px;"  value="{{ $record->SinAmputacion == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;  "> • Pie diabético (c/amputación)</td>
                    <td><input type="text" style="width: 20px;"  value="{{ $record->ConAmputacion == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;  "> • Episodios de hipoglicemia (últimos 6 meses)</td>
                    <td><input type="text" style="width: 20px;"  value="{{ $record->Hipoglicemia == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;  "> • Cetoacidosis</td>
                    <td><input type="text" style="width: 20px;"></td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;  ">• Nefropatía diabética</td>
                    <td><input type="text" style="width: 20px;"  value="{{ $record->Nefropatia == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;  ">• Enf. Isquémica corazón</td>
                    <td><input type="text" style="width: 20px;" value="{{ $record->EnfIsquemica == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;  ">• Enf. Cerebrovascular</td>
                    <td><input type="text" style="width: 20px;"  value="{{ $record->EnfCerebroVascular == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;  ">• Enf. Arterial periférica</td>
                    <td><input type="text" style="width: 20px;"  value="{{ $record->EnfArterial == 1 ? 'X' : '' }}"></td>
                </tr>
             
            </table>

            
        </td>
    </tr>
    <!-- Fila para VI. Tratamiento y VII. Resultados -->
    <tr>
        <td colspan="6" class="bbr bold dark table-header">VI. Tratamiento</td>
        <td colspan="6" class="bbr bold dark table-header">VII. Resultados</td>
    </tr>
    <!-- Fila para contenido de VI. Tratamiento y VII. Resultados -->
    <tr>
        <td colspan="6" class="bbr bold dark" style="text-align: left; padding-left: 10px; border: 1px solid black;">
            <!-- Contenido de Tratamiento -->
              
            <strong>Tratamiento Medicamentoso</strong><br>
            <ul class="custom-list">
                   
                <li>
                    {{ $record->TratamientoNoMed == 1 ? ' Si' : 'No' }}
                </li>
            </ul>
            <span>Tipo de Medicamento (seleccione una o mas) </span>

 
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td  style="text-align: left; padding-left: 10px;"> 1. Metformina</td>
                    <td><input type="text" style="width: 20px;" value="{{ $record->Metformina == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;"> 2.  Sulfonilureas (Glibenclamida, Glicazida, Glimepirida)</td>
                    <td><input type="text" style="width: 20px;" value="{{ $record->Sulfolinurea == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;"> 3. Inhibidores DPP-4 (Linagliptina, Sitagliptina, Vildagliptina, Saxagliptina)</td>
                    <td><input type="text" style="width: 20px;" value="{{ $record->InhibidoresDPP4 == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;"> 4. Insulinas Humanas (Rápida y NPH)</td>
                    <td><input type="text" style="width: 20px;" value="{{ $record->InsulinaHuman == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;  "> 5. Insulinas análoga</td>
                    <td><input type="text" style="width: 20px;" value="{{ $record->InsulinaAnalogas == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;  "> 6.  Glitazonas: (Pioglitazona)</td>
                    <td><input type="text" style="width: 20px;" value="{{ $record->Glitazonas == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;  "> 7.  Glifozinas (Empaglifozina, Dapagliflozin)</td>
                    <td><input type="text" style="width: 20px;" value="{{ $record->Glifozinas == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;  ">8. Agonistas de receptores GLP 1 </td>
                    <td><input type="text" style="width: 20px;"  value="{{ $record->Agonistas == 1 ? 'X' : '' }}"></td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;  ">9. Otros</td>
                    <td><input type="text" style="width: 20px;" value="{{ $record->OtroTratamiento }}"></td>
                </tr>
               
              
                {{-- <tr>
                    <td style="text-align: left; padding-left: 10px;"><strong>Tiempo tratamiento años</strong></td> <br>
                        <input type="text" style="width: 60px;" value="{{ $record->TiempoAnios }}">                 
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;"><strong>Tiempo tratamiento meses</strong></td> <br>
                        <input type="text" style="width: 60px;" value="{{ $record->TiempoMeses }}">                 
                </tr> --}}
                {{-- <tr>
                    <td style="text-align: left; padding-left: 10px;"><strong>Recibió educación en diabetes</strong></td> <br>

                    <td>
                              
                    <ul class="custom-list">
                   
                        <li>
                            {{ $record->Educacion == 1 ? 'NO' : ($record->Educacion == 2 ? 'SI' : '') }}
                        </li>
                    </ul>
                    </td>
                </tr> --}}
                {{-- <tr>
                    <td style="text-align: left; padding-left: 10px;"><strong>Cumplimiento del tratamiento</strong></td> <br>
                    <strong>-</strong>
                                        
                </tr> --}}
             
            </table>
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="text-align: left; padding-right: 20px;">
                        <strong>Tiempo tratamiento años</strong>
                        <ul class="custom-list">
                            <li>{{ $record->TiempoAnios }}</li>
                        </ul>
                    </td>
                    <td style="text-align: left;">
                        <strong>Tiempo tratamiento meses</strong>
                        <ul class="custom-list">
                            <li>{{ $record->TiempoMeses }}</li>
                        </ul>
                    </td>
                </tr>
            </table>
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="text-align: left; padding-right: 10px;">
                        <strong>Recibió educación en diabetes</strong>
                        <ul class="custom-list">
                            <li>{{ $record->Evaluado == 1 ? ' Si' : 'No' }}</li>
                        </ul>
                    </td>
                    <td style="text-align: left;">
                        <strong>Cumplimiento del tratamiento</strong>
                        <ul class="custom-list">
                            <li>-</li>
                        </ul>
                    </td>
                </tr>
            </table>
      
        </td>
        <td colspan="6" class="bbr bold dark" style="text-align: left; padding-left: 10px; border: 1px solid black;">
            <strong>Insulinas Análogas</strong>
 
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td  style="text-align: left; padding-left: 10px;">De Acción Rápida</td>
                    
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;"> • Lispro</td>
                    <td><input type="text" style="width: 20px;"></td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;"> • Glulisina</td>
                    <td><input type="text" style="width: 20px;"></td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;"> • Aspart</td>
                    <td><input type="text" style="width: 20px;"></td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;  "> De Acción Prolongada</td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;  "> • Degludec</td>
                    <td><input type="text" style="width: 20px;"></td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;  "> • Glargina 100</td>
                    <td><input type="text" style="width: 20px;"></td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 10px;  ">• Glargina 300</td>
                    <td><input type="text" style="width: 20px;"></td>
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
        }
</style>
