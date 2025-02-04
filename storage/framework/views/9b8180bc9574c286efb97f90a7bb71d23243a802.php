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

    <?php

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


        $edad = $atencion? $atencion->EdadText: null;
    ?>



    <table width="100%" border="0">
        

        <tr>
            <td colspan="1">
                <img src="<?php echo e($logoHospital); ?>" alt="Logo" style="height: 80px;">
                
            </td>
            <td colspan="5" class="text-center">
                <div class="text-center">
                    <div style="font-size: 18px; font-family: 'Verdana', sans-serif; font-weight: bold;"><?php echo e($nombre); ?></div>
                    <div style="font-size: 12px; font-family: 'Verdana', sans-serif;"><?php echo e($direccion); ?></div>
                    <div style="font-size: 12px; font-family: 'Verdana', sans-serif;">TEL: <?php echo e($telefono); ?></div>
                    <div style="font-size: 12px; font-family: 'Verdana', sans-serif;">RUC: <?php echo e($ruc); ?></div>
                    <div style="font-size: 12px; font-family: 'Verdana', sans-serif;"><b><?php echo e($now->format('d/m/Y')); ?> - <?php echo e($now->format('H:i A')); ?></b></div>
                </div>

            </td>
            <td colspan="1" class="text-right">
                <img src="<?php echo e($logoRegion); ?>" alt="logo" height="80px">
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
                    <?php echo e($paciente->NumeroHistoria); ?>

                </div>
            </td>
        </tr>

        <tr>
            <td>Nombre del Paciente:</td>
            <td colspan="2"><?php echo e($paciente->ApellidoPaterno.' '.$paciente->ApellidoMaterno); ?></td>
            <td colspan="2"><?php echo e($paciente->Nombres); ?></td>
            <td colspan="1">Edad:</td>
            <td colspan="1"><?php echo e($edad); ?></td>
        </tr>

        <tr>
            <td colspan="1">Fecha de Nacimiento:</td>
            <td colspan="1"><?php echo e($paciente->FechaNacimiento->format('d/m/Y')); ?></td>
            <td colspan="1">Sexo:</td>
            <td colspan="1"><?php echo e($paciente->Sexo->Descripcion); ?></td>
            <td colspan="1">Tipo de Doc.:</td>
            <td colspan="1"><?php echo e($paciente->DocIdentidad->Descripcion); ?></td>
            <td colspan="1">N° <?php echo e($paciente->NroDocumento); ?></td>
        </tr>

        <tr>
            <td colspan="1">Grado de Instrucción:</td>
            <td colspan="2"><?php echo e($paciente->GradoInstruccion->Descripcion); ?></td>
            <td colspan="1">Estado Civil:</td>
            <td colspan="1"><?php echo e($paciente->EstadoCivil->Descripcion); ?></td>
            <td colspan="1">Etnia:</td>
            <td colspan="1"><?php echo e(ucfirst(strtolower($paciente->Etnia->nombre))); ?></td>
        </tr>

        <tr>
            <td colspan="1">Idioma:</td>
            <td colspan="2"><?php echo e($paciente->Idioma->Lengua); ?></td>
            <td colspan="1">Correo:</td>
            <td colspan="1"><?php echo e($paciente->Email); ?></td>
            <td colspan="1">Telefono:</td>
            <td colspan="1"><?php echo e($paciente->Telefono); ?></td>
        </tr>

        <tr>
            <td colspan="1">Grupo y Factor:</td>
            <td colspan="2">
                <?php echo e($paciente->GrupoSanguineo.''.$paciente->FactorRh); ?>

            </td>
            <td colspan="1">Religion:</td>
            <td colspan="1"><?php echo e(ucfirst(strtolower($paciente->Religion))); ?></td>
            <td colspan="1">Seguro:</td>
            <td colspan="1">
                <?php echo e($fuenteFinanciamiento? ucfirst(strtolower($fuenteFinanciamiento->Descripcion)): ''); ?>

                <?php echo e($filiacion? ': '.$filiacion->NroAfiliacion: ''); ?>

            </td>

        </tr>
        <tr>
            <td colspan="1">Ocupación:</td>
            <td colspan="2"><?php echo e(ucfirst(strtolower($paciente->Ocupacion->descripcion))); ?></td>
            <td colspan="1">N° Archivo:</td>
            <td colspan="1"><?php echo e(ucfirst(strtolower($paciente->NroHistoriaClinica))); ?></td>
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
            <td colspan="2"><?php echo e($paciente->DistritoDomicilio->Nombre); ?></td>
            <td colspan="2"><?php echo e($paciente->DistritoDomicilio->Provincia->Nombre); ?></td>
            <td colspan="1"><?php echo e($paciente->DistritoDomicilio->Provincia->Departamento->Nombre); ?></td>
            <td colspan="1"><?php echo e($paciente->paisDomicilio->Nombre); ?></td>
        </tr>
        <tr>
            <td colspan="1"></td>
            <td colspan="2"><?php echo e(ucfirst(strtolower($paciente->DireccionDomicilio))); ?></td>
        </tr>
        <tr>
            <td colspan="1">Lugar de Nacimiento:</td>
            <td colspan="2"><?php echo e($paciente->DistritoNacimiento->Nombre); ?></td>
            <td colspan="2"><?php echo e($paciente->DistritoNacimiento->Provincia->Nombre); ?></td>
            <td colspan="1"><?php echo e($paciente->DistritoNacimiento->Provincia->Departamento->Nombre); ?></td>
            <td colspan="1"><?php echo e($paciente->paisNacimiento->Nombre); ?></td>
        </tr>
        <tr>
            <td colspan="1">Lugar de Procedencia:</td>
            <td colspan="2"><?php echo e($paciente->DistritoProcedencia->Nombre); ?></td>
            <td colspan="2"><?php echo e($paciente->DistritoProcedencia->Provincia->Nombre); ?></td>
            <td colspan="1"><?php echo e($paciente->DistritoProcedencia->Provincia->Departamento->Nombre); ?></td>
            <td colspan="1"><?php echo e($paciente->paisProcedencia->Nombre); ?></td>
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
            <td colspan="2"><?php echo e($paciente->padreApellidoPaterno.' '.$paciente->padreApellidoMaterno); ?></td>
            <td colspan="2"><?php echo e($paciente->padrePrimerNombre.' '.$paciente->padrePrimerNombre); ?></td>
            <td colspan="2"><?php echo e($paciente->padreDocumento); ?></td>
        </tr>
        <tr>
            <td colspan="1">Nombre de la Madre:</td>
            <td colspan="2"><?php echo e($paciente->madreApellidoPaterno.' '.$paciente->madreApellidoMaterno); ?></td>
            <td colspan="2"><?php echo e($paciente->madrePrimerNombre.' '.$paciente->madrePrimerNombre); ?></td>
            <td colspan="2"><?php echo e($paciente->madreDocumento); ?></td>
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
                    <?php echo e($paciente->Observacion); ?>

                </div>
            </td>
        </tr>
    </table>
</body>
</html>
<?php /**PATH C:\laragon\www\pakamuros\Modules/ArchivoClinico\Resources/views/reports/hoja-filiacion.blade.php ENDPATH**/ ?>