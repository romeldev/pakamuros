

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
</head>
<table border="1" style="border-collapse: collapse; width: 100%; font-size: 10pt;">
    

    <tr style="height: 10px;">
        <td colspan="5" style="border: 1px solid black; padding: 1px; text-align: left;">
            <img src="{{ imgInline('fua/logo.png') }}" alt="" width="300px">
        </td>
        <td colspan="1" style="border: 1px solid black; font-size: 10pt;">DIABETES FICHA DE SEGUIMIENTO </td>
    </tr>
    <tr>
        <td colspan="4" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">Establecimiento</td>
        <td colspan="1" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;"> N° H.C</td>
        <td colspan="1" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;"> N° de Ficha</td>
    </tr>
    @foreach($records as $record)
    <tr>
        <td colspan="4" class="bbrl" style='font-size: 11pt; padding: 1px;'>{{ $record->EESS }}</td>
        <td colspan="1" class="bbr" style='font-size: 11pt; padding: 1px;'>{{ $record->NroDocumento }}</td>
        <td colspan="1" class="bbr" style='font-size: 11pt; padding: 1px;'></td>
    </tr>
    @endforeach
    <tr>
        <td colspan="4" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">Ap. Paterno</td>
        <td colspan="1" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;">Ap. Materno</td>
        <td colspan="1" style="border: 1px solid black; font-weight: bold; background-color: #f0f0f0; text-align: center;"> Nombres</td>
    </tr>
    @foreach($records as $record)
    <tr>
        <td colspan="4" class="bbrl" style='font-size: 11pt; padding: 1px;'>{{ $record->ApellidoPaterno }}</td>
        <td colspan="1" class="bbr" style='font-size: 11pt; padding: 1px;'>{{ $record->ApellidoMaterno }}</td>
        <td colspan="1" class="bbr" style="font-size: 11pt; padding: 1px;">{{ $record->PrimerNombre }} @if($record->SegundoNombre) {{ $record->SegundoNombre }}@endif 
        </td>
    </tr>
    @endforeach
    <tr>
        <td colspan="3" class="bbrl bold dark" style='font-weight: bold !important; padding: 1px;'>SEXO</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>FECHA</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>DIA</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>MES</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>AÑO</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>Edad</td>
    </tr>
    <tr>
        <td colspan="2" class="bbrl bold dark" style='font-weight: bold !important; padding: 1px;'>MASCULINO</td>
    <td colspan="1" class="bbr" style="font-size: 9pt; padding: 1px; text-align: center;">
        @if ($record->Descripcion == 'Masculino')
            X
        @else
            &nbsp; 
        @endif
    </td>
        <td colspan="2" class="bbr bold dark" rowspan="2" style='font-weight: bold !important; padding: 1px;'>FECHA NACIMIENTO</td>
        <td colspan="2" class="bbr" rowspan="2" style='font-size: 9pt; padding: 1px;'>{{ $record->DiaNacimiento }}</td>
        <td colspan="2" class="bbr" rowspan="2" style='font-size: 9pt; padding: 1px;'>{{ $record->MesNacimiento }}</td>
        <td colspan="2" class="bbr" rowspan="2" style='font-size: 9pt; padding: 1px;'>{{ $record->AnoNacimiento }}</td>
        <td colspan="2" class="bbr" rowspan="2" style='font-size: 9pt; padding: 1px;'>{{ $record->Edad }}</td>
    </tr>
    <tr>
        <td colspan="2" class="bbrl bold dark" style='font-weight: bold !important; padding: 1px;'>FEMENINO</td>
        <td colspan="1" class="bbr" style="font-size: 9pt; padding: 1px; text-align: center;">
            @if ($record->Descripcion == 'Femenino')
                X
            @else
                &nbsp;
            @endif
        </td>    
    </tr>
    <tr>
        <td colspan="3" class="bbrl bold dark" style='font-weight: bold !important; padding: 1px;'>TDI</td>
        <td colspan="3" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>N° DOCUMENTO DE IDENTIDAD</td>
    </tr> 
    <tr>
        <td colspan="3" class="bbrl" style='font-size: 9pt; padding: 1px;'>{{ $record->NombreDoc }}</td>
        <td colspan="3" class="bbr" style='font-size: 9pt; padding: 1px;'>{{ $record->NroDocumento }}</td>
    </tr>
    <tr>
        <td colspan="2" class="bbrl bold dark" style='font-weight: bold !important; padding: 1px;'>GRADO DE INSTRUCCIÓN</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>ETNIA</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>IDIOMA</td>
    </tr> 
    <tr>
        <td colspan="2" class="bbrl" style='font-size: 9pt; padding: 1px;'>{{ $record->GradoI }}</td>
        <td colspan="2" class="bbr" style='font-size: 9pt; padding: 1px;'>{{ $record->desetni }}</td>
        <td colspan="2" class="bbr" style='font-size: 9pt; padding: 1px;'>{{ $record->Lengua }}</td>
    </tr>
    <tr>
        <td colspan="2" class="bbrl bold dark" style='font-weight: bold !important; padding: 1px;'>PAIS</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>DEPARTAMENTO</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>PROVINCIA</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>DISTRITO</td>
    </tr> 
    <tr>
        <td colspan="2" class="bbrl" style='font-size: 9pt; padding: 1px;'>{{ $record->NombrePais }}</td>
        <td colspan="2" class="bbr" style='font-size: 9pt; padding: 1px;'>{{ $record->NombreDep }}</td>
        <td colspan="2" class="bbr" style='font-size: 9pt; padding: 1px;'>{{ $record->NombreProv }}</td>
        <td colspan="2" class="bbr" style='font-size: 9pt; padding: 1px;'>{{ $record->NombreDis }}</td>
    </tr>
    <tr>
        <td colspan="2" class="bbrl bold dark" style='font-weight: bold !important; padding: 1px;'>PAIS</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>DEPARTAMENTO</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>PROVINCIA</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>DISTRITO</td>
    </tr> 
    <tr>
        <td colspan="2" class="bbrl" style='font-size: 9pt; padding: 1px;'>{{ $record->PaisDom }}</td>
        <td colspan="2" class="bbr" style='font-size: 9pt; padding: 1px;'>{{ $record->DepartamentoDom }}</td>
        <td colspan="2" class="bbr" style='font-size: 9pt; padding: 1px;'>{{ $record->ProvinciaDom }}</td>
        <td colspan="2" class="bbr" style='font-size: 9pt; padding: 1px;'>{{ $record->DistritoDom }}</td>
    </tr>
    <tr>
        <td colspan="2" class="bbrl bold dark" style='font-weight: bold !important; padding: 1px;'>DIRECCIÓN</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>TELEFONO FIJO</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>CELULAR</td>
    </tr> 
    <tr>
        <td colspan="2" class="bbrl" style='font-size: 9pt; padding: 1px;'>{{ $record->DireccionDomicilio }}</td>
        <td colspan="2" class="bbr" style='font-size: 9pt; padding: 1px;'></td>
        <td colspan="2" class="bbr" style='font-size: 9pt; padding: 1px;'>{{ $record->Telefono }}</td>
    </tr>


 
</table>
