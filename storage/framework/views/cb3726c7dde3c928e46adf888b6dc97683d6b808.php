<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Pacientes Pediátricos</title>

    
    
    <link rel="stylesheet" href="<?php echo e(asset('css/oficio.css')); ?>">
    
</head>
<body>
    <?php
        $paciente = $atencion->paciente;
        $filiacion = $atencion->DatosAdicionales->SisFiliacion;

        $diagnosticosIngreso = $atencion->AtencionDiagnosticosIngreso;
        $diagnosticosEgreso = $atencion->AtencionDiagnosticosEgreso;

        use Carbon\Carbon;

        $fechaNacimiento = $atencion->paciente->FechaNacimiento; // Fecha de nacimiento del paciente
        $edad = Carbon::parse($fechaNacimiento)->age; // Calcular la edad

        $genero = $atencion->paciente->IdTipoSexo;

        $valor0 = 0;
        $valor1 = 1;
        $valor2 = 2;
        $valor3 = 3;
        $valor4 = 4;

        $valorEdad0 = 0;
        $valorEdad1 = 1;
        $valorEdad2 = 2;
        $valorEdad3 = 3;
        $valorEdad4 = 4;

        $valorGenero1 = 1;
        $valorGenero2 = 2;

        $puntajeEdad = 0;

        switch ($edad) {
            case ($edad < 3):
                $puntajeEdad = 4;
                $valorEdad0 = '-';
                $valorEdad1 = '-';
                $valorEdad2 = '-';
                $valorEdad3 = '-';
                break;
            case ($edad >= 3 && $edad < 7):
                $puntajeEdad = 3;
                $valorEdad0 = '-';
                $valorEdad1 = '-';
                $valorEdad2 = '-';
                $valorEdad4 = '-';
                break;
            case ($edad >= 7 && $edad < 13):
                $puntajeEdad = 2;
                $valorEdad0 = '-';
                $valorEdad1 = '-';
                $valorEdad3 = '-';
                $valorEdad4 = '-';
                break;
            case ($edad >= 13):
                $puntajeEdad = 1;
                $valorEdad0 = '-';
                $valorEdad2 = '-';
                $valorEdad3 = '-';
                $valorEdad4 = '-';
                break;
            default:
                $puntajeEdad = 0; // Por si la edad no es válida
                break;
        }
        switch ($genero) {
            case ($genero == 1):
                $puntajeGenero = 2;
                $valorGenero1 = '-';
                break;
            case ($genero == 2):
                $puntajeGenero = 1;
                $valorGenero2 = '-';
                break;
            default:
                $puntajeGenero = 0; // Por si la genero no es válida
                break;
        }
        $puntajeEHD = $puntajeEdad + $puntajeGenero;
    ?>

    
    <div class="text-center">
        <h2>HOJA DE VALORACIÓN DE RIESGOS DE PACIENTES PEDIÁTRICOS</h2>
    </div>

    
    
    <table style="border: 1px solid black; border-collapse: collapse;" width="100%">
        <tr>
            <td colspan="6" height="20px" style="vertical-align: middle; border: 1px solid black;">
                <b>Servicio:</b>&nbsp;<?php echo e($atencion->ServicioEgreso->Nombre); ?> 
            </td>
        </tr>
        <tr>
            <td height="20px" style="vertical-align: middle; border: 1px solid black;"><b>Apellido Paterno:</b></td>
            <td style="vertical-align: middle; border: 1px solid black;"><b>Apellido Materno:</b></td>
            <td style="vertical-align: middle; border: 1px solid black;"><b>Nombres:</b></td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>Edad:</b></td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>N° Cama:</b></td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>N° Historia Clínica:</b></td>
        </tr>
        <tr>
            <td height="20px" style="vertical-align: middle; border: 1px solid black;"><?php echo e($atencion->paciente->ApellidoPaterno); ?></td>
            <td style="vertical-align: middle; border: 1px solid black;"><?php echo e($atencion->paciente->ApellidoMaterno); ?></td>
            <td style="vertical-align: middle; border: 1px solid black;"><?php echo e($atencion->paciente->PrimerNombre); ?> <?php echo e($atencion->paciente->SegundoNombre); ?> <?php echo e($atencion->paciente->TercerNombre); ?></td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($paciente->EdadText); ?></td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($atencion->CamaEgreso->Codigo); ?></td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($paciente->NumeroHistoria); ?></td>
        </tr>
    </table>
    <br>
    <table border="0" width="100%">
        <tr>
            <td width="50%">
                <table style="border: 1px solid black; border-collapse: collapse; margin-left: 0;">
                    <tr>
                        <td colspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="35px">
                            EVALUACIÓN DE RIESGO DE CAIDAS <br> (ESCALA HUMPTY DUMPTY)
                        </td>
                    </tr>
                    
                    <tr>
                        <td rowspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" width="100px" height="60px">ITEMS</td>
                        <td rowspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="60px">RESPUESTA</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">Fecha: <br> <span style="font-size: 10px;"><b><?php echo e(now()->format('d/m/Y')); ?></b></span></td>
                    </tr>
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">Puntaje</td>
                    </tr>
                    
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">EDAD</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Menos de 3 años</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valorEdad4); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">De 3 - 7 años</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valorEdad3); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">De 7 - 13 años</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valorEdad2); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Más de 13 años</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valorEdad1); ?></td>
                    </tr>
                    
                    <tr>
                        <td rowspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;">GÉNERO</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Hombre</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valorGenero2); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Mujer</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valorGenero1); ?></td>
                    </tr>
                    
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">DIAGNÓSTICO</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Problemas Neurológicos</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor4); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Alteraciones de Oxigenación</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor3); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Transtorno Psíquico o de conducta</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor2); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Otro Diagnóstico</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor1); ?></td>
                    </tr>
                    
                    <tr>
                        <td rowspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;">DETERIORO COGNITIVO</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">No conoce sus limitaciones</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor3); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Se le olvida sus limitaciones</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor2); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Orientado en sus propías capacidades</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor1); ?></td>
                    </tr>

                    
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">FACTORES AMBIENTALES</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="30px">Historia de caidas de bebé o niño pequeño desde la cama</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor4); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="30px">Utiliza dispositivos de ayuda en la cuna, iluminación, muebles</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor3); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Paciente en la cama</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor2); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Paciente que deambula</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor1); ?></td>
                    </tr>
                    
                    <tr>
                        <td rowspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;">CIRUGÍA O SEDACIÓN ANESTÉSICA</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Dentro de 24 horas</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor3); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Dentro de 48 horas</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor2); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Más de 48 horas/ninguna</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor1); ?></td>
                    </tr>
                    
                    <tr>
                        <td rowspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;">MEDICACIÓN</td>
                        <td style="text-alignleft; vertical-align: middle; border: 1px solid black;" height="60px">
                            
                                Uso de múltiples medicamentos, sedantes hipnóticos, barbitúricos, fenotiazinas, antidepresivos, laxantes/diuréticos, narcóticos
                            
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor3); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="30px">Uno de los medicamentos antes mencionados</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor2); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Ninguno</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor1); ?></td>
                    </tr>
                    
                    <tr>
                        <td colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="35px">PUNTAJE OBTENIDO</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><span style="font-size: 15px"><b><?php echo e($puntajeEHD); ?></b></span></td>
                    </tr>
                </table>
            </td>
            <td>
                <table width="99%" style="border: 1px solid black; border-collapse: collapse; margin-left: auto;">
                    <tr>
                        

                        <td colspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="35px" width="95%" >
                            VALORACIÓN DE RIESGO DE ÚLCERAS POR PRESIÓN <br> ESCALA BRADEN Q (1 MES - 14 AÑOS)
                        </td>
                    </tr>
                    
                    <tr>
                        <td rowspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="60px" width="90px">ITEMS</td>
                        <td rowspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="60px">RESPUESTA</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">Fecha: <br> <span style="font-size: 10px;"><b><?php echo e(now()->format('d/m/Y')); ?></b></span></td>
                    </tr>
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">Puntaje</td>

                    </tr>
                    
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;" width="28%">MOVILIDAD</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px" width="40%">Completamente Inmóvil</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" width="16%"><?php echo e($valor1); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Muy Limitado</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor2); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Ligeramente Limitado</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor3); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Sin Limitaciones</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor4); ?></td>
                    </tr>
                    
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;" width="28%">ACTIVIDAD</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px" width="40%">Encamado</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" width="16%"><?php echo e($valor1); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Sentado</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor2); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Camina Ocasionalmente</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor3); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Camina Con Frecuencia</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor4); ?></td>
                    </tr>
                    
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">PERCEPCIÓN SENSORIAL</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Completamente Limitada</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor1); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Muy Limitada</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor2); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Ligeramente Limitada</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor3); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Sin Limitaciones</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor4); ?></td>
                    </tr>
                    
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">HUMEDAD</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Constantemente Húmedo</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor1); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Frecuentemente Húmedo</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor2); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Ocasionalmente Húmedo</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor3); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Casi Nunca</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor4); ?></td>
                    </tr>
                    
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">FRICCIÓN Y CIZALLAMIENTO</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Probablemente Importante</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor1); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Problemática</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor2); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Problema Potencial</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor3); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Sin Problemas</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor4); ?></td>
                    </tr>
                    
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">NUTRICIÓN</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Muy Pobre</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor1); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Inadecuada</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor2); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Adecuada</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor3); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Excelente</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor4); ?></td>
                    </tr>
                    
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">PERFUSIÓN</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Extremadamente Comprometida</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor1); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Comprometida</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor2); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Adecuada</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor3); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Excelente</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor4); ?></td>
                    </tr>
                    
                    <tr>
                        <td colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="35px">PUNTAJE OBTENIDO</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"></td>
                    </tr>
                    
                </table>
            </td>
        </tr>
        <tr>
            <td width="50%">
                <table style="border: 1px solid black; border-collapse: collapse; margin-left: 0;">
                    
                    <tr>
                        <td width="250px" height="20px" style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>NIVEL DE RIESGO</b></td>
                        <td width="180px" style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>PUNTAJE</b></td>
                    </tr>
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">Medidas Generales Sin Riesgo</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">< 7 Puntos</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">Riesgo Bajo</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">7 - 11 Puntos</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">Riesgo Alto</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">> 12 Puntos</td>
                    </tr>
                </table>
            </td>
            <td>
                <table width="99%" style="border: 1px solid black; border-collapse: collapse; margin-left: auto;">
                    
                    <tr>
                        <td width="50%" height="20px" style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>NIVEL DE RIESGO</b></td>
                        <td width="50%" style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>PUNTAJE</b></td>
                    </tr>
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">Riesgo Bajo</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">15 - 16 Puntos</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">Riesgo Moderado</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">13 - 14 Puntos</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">Riesgo Alto</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">≤ 12 Puntos</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    <br> <br>
    <table width="40%" style="border: 1px solid black; border-collapse: collapse; margin-left: 250px;" >
        <tr>
            <td style="text-align: center; vertical-align: bottom; border: 1px solid black;" height="180px">FIRMA Y SELLO DE LA ENFERMERA RESPONSABLE</td>
        </tr>
    </table>
    
            
</body>
</html>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Emergencia\Resources/views/reports/caidasPediatricos.blade.php ENDPATH**/ ?>