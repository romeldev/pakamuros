<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Hoja de Filiación</title>

    <style>
        .text-bold {
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .title {
            display: inline-block;
            font-size: 32px;
            font-weight: bold;
            border: 2px solid black;
            padding: 10px;
            font-weight: bold;
        }

        body {
            font-family: Arial;
            font-size: 14px !important;
        }


        .table {
            width: 100%;
            border-collapse: collapse; /* Colapsar bordes para evitar espacios entre celdas */
        }

        .table th, .table td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        td.nb {
            border: initial !important;
            padding: initial !important;
            text-align: initial !important;
        }

        .table-no-border th, .table-no-border td {
            border: initial;
            padding: initial;
            text-align: initial;
        }

        .bg-grey {
            background: #CCCCCC;
        }

        .bg-yellow {
            background: #FAFCE2;
        }

        .text-examenes {
            background: #BBDEFB !important;
            height: 200px;
        }
        .text-tratamiento {
            background: #BBDEFB !important;
            height: 130px;
        }
        .text-anamnesis {
            background: #BBDEFB !important;
            height: 130px;
        }
        .text-examen-fisico {
            background: #BBDEFB !important;
            height: 130px;
        }


        .card-border {
            border: 1px solid black;
            padding: 5px;
            font-weight: bold;
            display: inline-block;
            border-radius: 5px;
        }

        .observacion {
            border: 1px solid black;
            width: 100%;
            min-height: 100px;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .cell-container {
            display: flex;
            align-items: flex-end;
            height: 100%; /* Asegura que la celda ocupe toda la altura disponible */
        }


        th, td {
            padding: 8px;
        }

    </style>
</head>
<body>

    @php

        $datosGenerales = \Modules\Common\Models\Parametro::where('Tipo', 'DATOS_GENERALES')->get();
        $getValue = function($codigo) use($datosGenerales) {
            return $datosGenerales->firstWhere('Codigo', $codigo)->ValorTexto ?? '';
        };

        $nombre =  $getValue('NOMBRE');
        $ruc =  $getValue('RUC_EESS');
        $direccion =  $getValue('DIRECCION');
        $telefono =  $getValue('TELEFONO');
        $logoHospital = logoHospital('base64');
        $logoRegion = logoRegion('base64');

        $now = now();


        $edad = $atencion? $atencion->EdadAtencionText: null;
    @endphp



    <table width="100%" border="0">
        {{-- <tr>
            <td>1</td>
            <td>2</td>
            <td>3</td>
            <td>4</td>
            <td>5</td>
            <td>6</td>
            <td>7</td>
        </tr> --}}

        <tr>
            <td colspan="1">
                <img src="{{ $logoHospital }}" alt="Logo" style="height: 80px;">
                {{-- <img src="{{imgInLine('img/logo/logo-ticket-exact.png')}}" alt="Logo" style="width: 200px;"> --}}
            </td>
            <td colspan="5" class="text-center">
                <div class="text-center">
                    <div style="font-size: 18px; font-family: 'Verdana', sans-serif; font-weight: bold;">{{ $nombre }}</div>
                    <div style="font-size: 12px; font-family: 'Verdana', sans-serif;">{{ $direccion }}</div>
                    <div style="font-size: 12px; font-family: 'Verdana', sans-serif;">TEL: {{ $telefono }}</div>
                    <div style="font-size: 12px; font-family: 'Verdana', sans-serif;">RUC: {{ $ruc }}</div>
                    <div style="font-size: 12px; font-family: 'Verdana', sans-serif;"><b>{{ $now->format('d/m/Y') }} - {{ $now->format('H:i A') }}</b></div>
                </div>

            </td>
            <td colspan="1" class="text-right">
                <img src="{{ $logoRegion }}" alt="logo" height="80px">
            </td>
        </tr>
        <tr>
            <td colspan="7"><hr style="margin-top: -8px; border-color: black; "></td>
        </tr>
        <tr>
            <td colspan="1">
                <div class="card-border" style="position: absolute">
                    DATOS DE TITULAR
                </div>
            </td>
            <td colspan="5" class="text-center">
                <h2>
                    HOJA DE FILIACIÓN
                </h2>
            </td>
            <td colspan="1" class="text-right">
                <div class="card-border text-center">
                    N° de Historia Clinica
                    <hr>
                    {{ $paciente->NumeroHistoria }}
                </div>
            </td>
        </tr>

        <tr>
            <td>Nombre del Paciente:</td>
            <td colspan="2">{{ $paciente->ApellidoPaterno.' '.$paciente->ApellidoMaterno }}</td>
            <td colspan="2">{{ $paciente->Nombres }}</td>
            <td colspan="1">Edad:</td>
            <td colspan="1">{{ $edad }}</td>
        </tr>

        <tr>
            <td colspan="1">Fecha de Nacimiento:</td>
            <td colspan="1">{{ $paciente->FechaNacimiento->format('d/m/Y') }}</td>
            <td colspan="1">Sexo:</td>
            <td colspan="1">{{ $paciente->Sexo->Descripcion }}</td>
            <td colspan="1">Tipo de Doc.:</td>
            <td colspan="1">{{ $paciente->DocIdentidad->Descripcion }}</td>
            <td colspan="1">N° {{ $paciente->NroDocumento }}</td>
        </tr>

        <tr>
            <td colspan="1">Grado de Instrucción:</td>
            <td colspan="2">{{ $paciente->GradoInstruccion->Descripcion }}</td>
            <td colspan="1">Estado Civil:</td>
            <td colspan="1">{{ $paciente->EstadoCivil->Descripcion }}</td>
            <td colspan="1">Etnia:</td>
            <td colspan="1">{{ ucfirst(strtolower($paciente->Etnia->nombre)) }}</td>
        </tr>

        <tr>
            <td colspan="1">Idioma:</td>
            <td colspan="2">{{ $paciente->Idioma->Lengua }}</td>
            <td colspan="1">Correo:</td>
            <td colspan="1">{{ $paciente->Email }}</td>
            <td colspan="1">Telefono:</td>
            <td colspan="1">{{ $paciente->Telefono }}</td>
        </tr>

        <tr>
            <td colspan="1">Grupo y Factor:</td>
            <td colspan="2">
                {{ $paciente->GrupoSanguineo.''.$paciente->FactorRh }}
            </td>
            <td colspan="1">Religion:</td>
            <td colspan="1">{{ ucfirst(strtolower($paciente->Religion)) }}</td>
            <td colspan="1">Seguro:</td>
            <td colspan="1">
                {{ $fuenteFinanciamiento? ucfirst(strtolower($fuenteFinanciamiento->Descripcion)): '' }}
                {{ $filiacion? ': '.$filiacion->NroAfiliacion: ''}}
            </td>

        </tr>
        <tr>
            <td colspan="1">Ocupación:</td>
            <td colspan="2">{{ ucfirst(strtolower($paciente->Ocupacion->descripcion)) }}</td>
            <td colspan="1">N° Archivo:</td>
            <td colspan="1">{{ ucfirst(strtolower($paciente->NroHistoriaClinica)) }}</td>
        </tr>


        <tr>
            <td colspan="7">
                <div class="card-border">
                    DOMICILIO DEL AFILIADO TITULAR
                </div>
            </td>
        </tr>
        <tr>
            <td colspan="1">Domicilio Actual:</td>
            <td colspan="2">{{ $paciente->DistritoDomicilio->Nombre }}</td>
            <td colspan="2">{{ $paciente->DistritoDomicilio->Provincia->Nombre }}</td>
            <td colspan="1">{{ $paciente->DistritoDomicilio->Provincia->Departamento->Nombre }}</td>
            <td colspan="1">{{ $paciente->paisDomicilio->Nombre }}</td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="2">{{ucfirst(strtolower($paciente->DireccionDomicilio))}}</td>
        </tr>
        <tr>
            <td colspan="1">Lugar de Nacimiento:</td>
            <td colspan="2">{{ $paciente->DistritoNacimiento->Nombre }}</td>
            <td colspan="2">{{ $paciente->DistritoNacimiento->Provincia->Nombre }}</td>
            <td colspan="1">{{ $paciente->DistritoNacimiento->Provincia->Departamento->Nombre }}</td>
            <td colspan="1">{{$paciente->paisNacimiento->Nombre }}</td>
        </tr>
        <tr>
            <td colspan="1">Lugar de Procedencia:</td>
            <td colspan="2">{{ $paciente->DistritoProcedencia->Nombre }}</td>
            <td colspan="2">{{ $paciente->DistritoProcedencia->Provincia->Nombre }}</td>
            <td colspan="1">{{ $paciente->DistritoProcedencia->Provincia->Departamento->Nombre }}</td>
            <td colspan="1">{{$paciente->paisProcedencia->Nombre }}</td>
        </tr>

        <tr>
            <td colspan="7">
                <div class="card-border">
                    DATOS DEL APODERADO/ACOMPAÑANTE
                </div>
            </td>
        </tr>
        <tr>
            <td colspan="1">Nombre del Padre:</td>
            <td colspan="2">{{ $paciente->padreApellidoPaterno.' '.$paciente->padreApellidoMaterno }}</td>
            <td colspan="2">{{ $paciente->padrePrimerNombre.' '.$paciente->padrePrimerNombre }}</td>
            <td colspan="2">{{ $paciente->padreDocumento }}</td>
        </tr>
        <tr>
            <td colspan="1">Nombre de la Madre:</td>
            <td colspan="2">{{ $paciente->madreApellidoPaterno.' '.$paciente->madreApellidoMaterno }}</td>
            <td colspan="2">{{ $paciente->madrePrimerNombre.' '.$paciente->madrePrimerNombre }}</td>
            <td colspan="2">{{ $paciente->madreDocumento }}</td>
        </tr>

        <tr>
            <td colspan="7">
                <div class="card-border">
                    OBSERVACIONES
                </div>
            </td>
        </tr>

        <tr>
            <td colspan="7">
                <div class="observacion">
                    {{ $paciente->Observacion }}
                </div>
            </td>
        </tr>
    </table>
</body>
</html>
