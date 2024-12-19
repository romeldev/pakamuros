

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
</head>
<table border="1" style="border-collapse: collapse; width: 100%; font-size: 10pt;">
    

    <tr style="height: 10px;">
        <td colspan="4" style="border: 1px solid black; padding: 1px; text-align: left;">
            <img src="{{ imgInline('fua/logo.png') }}" alt="" width="300px">
        </td>
        <td colspan="8" style="border: 1px solid black; font-size: 10pt;">DIABETES FICHA DE SEGUIMIENTO </td>
    </tr>
    <tr>
        <td colspan="4" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">Establecimiento</td>
        <td colspan="4" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;"> N° H.C</td>
        <td colspan="4" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;"> N° de Ficha</td>
    </tr>
    @foreach($records as $record)
    <tr>
        <td colspan="4" class="bbrl" style='font-size: 11pt; padding: 1px; text-align: center;'>{{ $record->EESS }}</td>
        <td colspan="4" class="bbr" style='font-size: 11pt; padding: 1px; text-align: center;'>{{ $record->NroDocumento }}</td>
        <td colspan="4" class="bbr" style='font-size: 11pt; padding: 1px; text-align: center;'></td>
    </tr>
    @endforeach
    <tr>
        <td colspan="12" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; ">I. Datos del Paciente</td>
    </tr>
    <tr>
        <td colspan="4" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">Ap. Paterno</td>
        <td colspan="4" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">Ap. Materno</td>
        <td colspan="4" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;"> Nombres</td>
    </tr>
    @foreach($records as $record)
    <tr>
        <td colspan="4" class="bbrl" style='font-size: 11pt; padding: 1px; text-align: center;'>{{ $record->ApellidoPaterno }}</td>
        <td colspan="4" class="bbr" style='font-size: 11pt; padding: 1px; text-align: center;'>{{ $record->ApellidoMaterno }}</td>
        <td colspan="4" class="bbr" style="font-size: 11pt; padding: 1px; text-align: center;">{{ $record->PrimerNombre }} @if($record->SegundoNombre) {{ $record->SegundoNombre }}@endif 
        </td>
    </tr>
    @endforeach
    <tr>
        <td colspan="2" class="bbrl bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">SEXO</td>
        <td colspan="2" class="bbr bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">FECHA</td>
        <td colspan="2" class="bbr bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">DIA</td>
        <td colspan="2" class="bbr bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">MES</td>
        <td colspan="2" class="bbr bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">AÑO</td>
        <td colspan="2" class="bbr bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">Edad</td>
    </tr>
    <tr>
        <td colspan="2" class="bbrl bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">MASCULINO</td>
    <td colspan="1" class="bbr" style="font-size: 9pt; padding: 1px; text-align: center;">
        @if ($record->Descripcion == 'Masculino')
            X
        @else
            &nbsp; 
        @endif
    </td>
        <td colspan="1" class="bbr bold dark" rowspan="2" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">FECHA NACIMIENTO</td>
        <td colspan="2" class="bbr" rowspan="2" style='font-size: 9pt; padding: 1px; text-align: center;'>{{ $record->DiaNacimiento }}</td>
        <td colspan="2" class="bbr" rowspan="2" style='font-size: 9pt; padding: 1px; text-align: center;'>{{ $record->MesNacimiento }}</td>
        <td colspan="2" class="bbr" rowspan="2" style='font-size: 9pt; padding: 1px; text-align: center;'>{{ $record->AnoNacimiento }}</td>
        <td colspan="2" class="bbr" rowspan="2" style='font-size: 9pt; padding: 1px; text-align: center;'>{{ $record->Edad }}</td>
    </tr>
    <tr>
        <td colspan="2" class="bbrl bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">FEMENINO</td>
        <td colspan="1" class="bbr" style="font-size: 9pt; padding: 1px; text-align: center;">
            @if ($record->Descripcion == 'Femenino')
                X
            @else
                &nbsp;
            @endif
        </td>    
    </tr>
    <tr>
        <td colspan="4" class="bbrl bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">TDI</td>
        <td colspan="8" class="bbr bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">N° DOCUMENTO DE IDENTIDAD</td>
    </tr> 
    <tr >
        <td colspan="4" class="bbr" style='font-size: 11pt; padding: 1px; text-align: center;' >{{ $record->NombreDoc }}</td>
        <td colspan="8" class="bbr" style='font-size: 11pt; padding: 1px; text-align: center;'>{{ $record->NroDocumento }}</td>
    </tr>
    <tr>
        <td colspan="4" class="bbrl bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">GRADO DE INSTRUCCIÓN</td>
        <td colspan="4" class="bbr bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">ETNIA</td>
        <td colspan="4" class="bbr bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">IDIOMA</td>
    </tr> 
    <tr>
        <td colspan="4" class="bbrl" style='font-size: 11pt; padding: 1px; text-align: center;'>{{ $record->GradoI }}</td>
        <td colspan="4" class="bbr" style='font-size: 11pt; padding: 1px; text-align: center;'>{{ $record->desetni }}</td>
        <td colspan="4" class="bbr" style='font-size: 11pt; padding: 1px; text-align: center;'>{{ $record->Lengua }}</td>
    </tr>
    <tr>
        <td colspan="3" class="bbrl bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">PAIS</td>
        <td colspan="3" class="bbr bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">DEPARTAMENTO</td>
        <td colspan="3" class="bbr bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">PROVINCIA</td>
        <td colspan="3" class="bbr bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">DISTRITO</td>
    </tr> 
    <tr>
        <td colspan="3" class="bbrl" style='font-size: 11pt; padding: 1px; text-align: center;'>{{ $record->NombrePais }}</td>
        <td colspan="3" class="bbr" style='font-size: 11pt; padding: 1px; text-align: center;'>{{ $record->NombreDep }}</td>
        <td colspan="3" class="bbr" style='font-size: 11pt; padding: 1px; text-align: center;'>{{ $record->NombreProv }}</td>
        <td colspan="3" class="bbr" style='font-size: 11pt; padding: 1px; text-align: center;'>{{ $record->NombreDis }}</td>
    </tr>
    <tr>
        <td colspan="3" class="bbrl bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">PAIS</td>
        <td colspan="3" class="bbr bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">DEPARTAMENTO</td>
        <td colspan="3" class="bbr bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">PROVINCIA</td>
        <td colspan="3" class="bbr bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">DISTRITO</td>
    </tr> 
    <tr>
        <td colspan="3" class="bbrl" style='font-size: 11pt; padding: 1px; text-align: center;'>{{ $record->PaisDom }}</td>
        <td colspan="3" class="bbr" style='font-size: 11pt; padding: 1px; text-align: center;'>{{ $record->DepartamentoDom }}</td>
        <td colspan="3" class="bbr" style='font-size: 11pt; padding: 1px; text-align: center;'>{{ $record->ProvinciaDom }}</td>
        <td colspan="3" class="bbr" style='font-size: 11pt; padding: 1px; text-align: center;'>{{ $record->DistritoDom }}</td>
    </tr>
    <tr>
        <td colspan="4" class="bbrl bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">DIRECCIÓN</td>
        <td colspan="4" class="bbr bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">TELEFONO FIJO</td>
        <td colspan="4" class="bbr bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">CELULAR</td>
    </tr> 
    <tr>
        <td colspan="4" class="bbrl" style='font-size: 11pt; padding: 1px; text-align: center;'>{{ $record->DireccionDomicilio }}</td>
        <td colspan="4" class="bbr" style='font-size: 11pt; padding: 1px; text-align: center;'></td>
        <td colspan="4" class="bbr" style='font-size: 11pt; padding: 1px; text-align: center;'>{{ $record->Telefono }}</td>
    </tr>
    <tr>
        <td colspan="12" class="bbrl bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">TIPO DE SEGURO DE SALUD</td>
 
    </tr> 
    <tr>
        <td colspan="12" class="bbr" style='font-size: 11pt; padding: 1px; text-align: center;'>{{ $record->TipoSeguro }}</td>
    </tr>
    <tr>
        {{-- <td colspan="4" rowspan="2" class="bbrl bt" style="vertical-align: top; display: flex; align-items: center;">
            <div class="card dark bold" style="font-size: 6.3pt; font-weight: bold !important; margin-right: 5px;">
                II. Fecha de Captación
                    
                 <input type="checkbox" >
                <input type="checkbox" >
                <input type="checkbox" > 
            </div>
            
        </td>
         --}}
         <tr>
            <td colspan="1" class="bbrl bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">II. Fecha de Captación</td>
            <td colspan="1" class="bbr bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;"></td>
            <td colspan="1" class="bbr bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;"></td>
            <td colspan="1" class="bbr bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;"></td>
         

               
           
        </tr>
        <td colspan="8" class="bbrl bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;"> III. Datos de Laboratorio  
          
        </td>

       
            {{-- <div style="display: flex; align-items: center; gap: 5px; margin-bottom: 5px;">
                <span>Glicemia (ayunas)</span>
                <input type="checkbox" style="width: 150px;">
                <span >mg/dL</span>
            </div>
            <div style="display: flex; align-items: center; gap: 5px; margin-bottom: 5px;">
                    <span style="flex: 1; font-size: 6pt;">Glicemia Post Prandial</span>
                    <input type="checkbox" style="width: 150px;">
                    <span >mg/dL</span>
                </div>
                <div style="display: flex; align-items: center; gap: 5px; margin-bottom: 5px;">

                    <span style="flex: 1; font-size: 6pt;">TTG (2 horas) </span>
                    <input type="checkbox" style="width: 150px;">
                    <span >mg/dL</span>
                </div>
             <div style="display: flex; align-items: center; gap: 5px; margin-bottom: 5px;">
                    <span style="flex: 1; font-size: 6pt;">Hemoglobina Glicosilada </span>
                    <input type="checkbox" style="width: 150px;">
                    <span >%</span>
                </div>
                <div style="display: flex; align-items: center; gap: 5px; margin-bottom: 5px;">
                    <span style="flex: 1; font-size: 6pt;">Microalbuminuria </span>
                    <input type="checkbox" style="width: 150px;">
                    <span >mg/24 horas</span>
                </div>
                <div style="display: flex; align-items: center; gap: 5px; margin-bottom: 5px;">
                    <span style="flex: 1; font-size: 6pt;">Proteinuria (24 h) </span>
                    <input type="checkbox" style="width: 150px;">
                    <span >g/24 horas</span>
                </div>
                <div style="display: flex; align-items: center; gap: 5px; margin-bottom: 5px;">
                    <span style="flex: 1; font-size: 6pt;">Colesterol LDL  </span>
                    <input type="checkbox" style="width: 150px;">
                    <span >mg/dL</span>
                </div>
                <div style="display: flex; align-items: center; gap: 5px; margin-bottom: 5px;">
                    <span style="flex: 1; font-size: 6pt;">Colesterol Total  </span>
                    <input type="checkbox" style="width: 150px;">
                    <span >mg/dL</span>
                </div>
                <div style="display: flex; align-items: center; gap: 5px; margin-bottom: 5px;">
                    <span style="flex: 1; font-size: 6pt;">Triglicéridos  </span>
                    <input type="checkbox" style="width: 150px;">
                    <span >mg/dL</span>
                </div>
                <div style="display: flex; align-items: center; gap: 5px; margin-bottom: 5px;">
                    <span style="flex: 1; font-size: 6pt;">Colesterol HDL  </span>
                    <input type="checkbox" style="width: 150px;">
                    <span >mg/dL</span>
                </div>
                <div style="display: flex; align-items: center; gap: 5px; margin-bottom: 5px;">
                    <span style="flex: 1; font-size: 6pt;">Creatinina sérica  </span>
                    <input type="checkbox" style="width: 150px;">
                    <span >mg/dL</span>
                </div>
                <div style="display: flex; align-items: center; gap: 5px; margin-bottom: 5px;">
                    <span style="flex: 1; font-size: 6pt;">Cociente albúminacreatinina   </span>
                    <input type="checkbox" style="width: 150px;">
                    <span >mgalbúmina/gramo de creatinuria</span>
                </div>
                <div style="text-align: center; margin-top: 10px;">
                    <span><b>Estado del caso al momento de la consulta</b></span>
                </div> --}}
          
         
              
        <tr>
            <td colspan="3" class="bbrl bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">Edad (al diagnóstico de diabetes)</td>
            <td colspan="1" class="bbr" style="font-size: 9pt; padding: 1px; text-align: center;"> </td>
       </tr>
          
        <tr>
            <td colspan="3" class="bbrl bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">Tipo de Diabetes</td>
            <td colspan="1" class="bbr" style="font-size: 9pt; padding: 1px; text-align: center;"> </td>    
        </tr>
        <tr>
            <td colspan="4" class="bbrl bold dark" style="border: 1px solid black;   text-align: center;">
                <div style="display: flex; align-items: center; gap: 5px; margin-bottom: 5px;">
                    <span>Peso corporal </span>
                    <input type="checkbox" >
                    <span >Kg.</span>
                </div>
                <div style="display: flex; align-items: center; gap: 5px; margin-bottom: 5px;">
                        <span style="flex: 1; font-size: 6pt;">Talla</span>
                        <input type="checkbox" >
                        <span >m</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 5px; margin-bottom: 5px;">
    
                        <span style="flex: 1; font-size: 6pt;">Perímetro de cintura </span>
                        <input type="checkbox" >
                        <span >cm</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 5px; margin-bottom: 5px;">
    
                        <span style="flex: 1; font-size: 6pt;">PA sistólica </span>
                        <input type="checkbox" >
                        <span >mm Hg</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 5px; margin-bottom: 5px;">
    
                        <span style="flex: 1; font-size: 6pt;">PA diastólica </span>
                        <input type="checkbox" >
                        <span >mm Hg</span>
                    </div>
            </td>
        </tr>
        <tr>
            <td colspan="3" class="bbrl bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">Número de consultas (últimos 12 meses)</td>
            <td colspan="1" class="bbr" style="font-size: 9pt; padding: 1px; text-align: center;"></td>    
        </tr>
        <tr>
            <td colspan="3" class="bbrl bold dark" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">Número de hospitalizaciones (últimos 12 meses)</td>
            <td colspan="1" class="bbr" style="font-size: 9pt; padding: 1px; text-align: center;"></td>    
        </tr>
    </tr>

        
        
    
 
 
</table>
