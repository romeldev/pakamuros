<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Pacientes Adultos</title>

    
    
    <link rel="stylesheet" href="<?php echo e(asset('css/oficio.css')); ?>">
    
</head>
<body>
    <?php
        $paciente = $atencion->paciente;
        $filiacion = $atencion->DatosAdicionales->SisFiliacion;

        $diagnosticosIngreso = $atencion->AtencionDiagnosticosIngreso;
        $diagnosticosEgreso = $atencion->AtencionDiagnosticosEgreso;
        $valor0 = 0;
        $valor1 = 1;
        $valor2 = 2;
        $valor3 = 3;
        $valor4 = 4;
    ?>

    
    <div class="text-center">
        <h2>HOJA DE VALORACIÓN DE RIESGOS DE PACIENTES ADULTOS</h2>
    </div>

    
    
    <table style="border: 1px solid black; border-collapse: collapse;" width="100%">
        <tr>
            <td colspan="6" height="20px" style="vertical-align: middle; border: 1px solid black;">
                <b>Servicio:</b>&nbsp;<?php echo e($atencion->estanciaActual->servicio->Nombre); ?>

            </td>
        </tr>
        <tr>
            <td height="20px" style="vertical-align: middle; border: 1px solid black;"><b>Apellido Paterno:</b></td>
            <td style="vertical-align: middle; border: 1px solid black;"><b>Apellido Materno:</b></td>
            <td style="vertical-align: middle; border: 1px solid black;"><b>Nombres:</b></td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>Edad:</b></td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>Fecha Registro:</b></td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>N° Historia Clínica:</b></td>
        </tr>
        <tr>
            <td height="20px" style="vertical-align: middle; border: 1px solid black;"><?php echo e($atencion->paciente->ApellidoPaterno); ?></td>
            <td style="vertical-align: middle; border: 1px solid black;"><?php echo e($atencion->paciente->ApellidoMaterno); ?></td>
            <td style="vertical-align: middle; border: 1px solid black;"><?php echo e($atencion->paciente->PrimerNombre); ?> <?php echo e($atencion->paciente->SegundoNombre); ?> <?php echo e($atencion->paciente->TercerNombre); ?></td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($paciente->EdadText); ?></td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($escala->FechaRegistro); ?></td>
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
                            EVALUACIÓN DE RIESGO DE CAIDAS EN PACIENTES ADULTOS <br> (ESCALA DE J. H. DOWNTON)
                        </td>
                    </tr>
                    
                    <tr>
                        <td rowspan="2" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="70px">VARIABLES</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">Fecha: <br> <span style="font-size: 10px;"><b><?php echo e(now()->format('d/m/Y')); ?></b></span></td>
                    </tr>
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">Puntaje</td>
                    </tr>
                    
                    <tr>
                        <td rowspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" width="120px">CAIDAS PREVIAS</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px" width="190px">SI</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor1); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">NO</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor0); ?></td>
                    </tr>
                    
                    <tr>
                        <td rowspan="7" style="text-align: center; vertical-align: middle; border: 1px solid black;">USO DE MEDICAMENTOS</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Ninguno</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor0); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Tranquilizantes/Sedantes</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor1); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Diuréticos</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor1); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Hipotensores (No diuréticos)</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor1); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Antiparkinsorianos</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor1); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Antidepresivos</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor1); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Otros Medicamentos</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor1); ?></td>
                    </tr>
                    
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">DÉFICIT SENSORIAL</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Ninguno</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor0); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Alteraciones Visuales</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor1); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Alteraciones Auditivas</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor1); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Extremidades (ICTUS)</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor1); ?></td>
                    </tr>
                    
                    <tr>
                        <td rowspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;">ESTADO MENTAL</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Orientado</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor0); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Confuso</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor1); ?></td>
                    </tr>
                    
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">DEAMBULACIÓN</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Normal</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor0); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Segura con Ayuda</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor1); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Insegura con Ayuda/Sin Ayuda</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor1); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">No Deambula</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor1); ?></td>
                    </tr>
                    
                    <tr>
                        <td colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="35px">PUNTAJE OBTENIDO</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"></td>
                    </tr>
                </table>
            </td>
            <td>
                <table width="99%" style="border: 1px solid black; border-collapse: collapse; margin-left: auto;">
                    <tr>
                        <td colspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="35px">VALORACIÓN DE RIESGO DE ÚLCERAS POR PRESIÓN <br> (ESCALA DE NORTON)</td>
                    </tr>
                    
                    <tr>
                        <td rowspan="2" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="70px">VARIABLES</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">Fecha: <br> <span style="font-size: 10px;"><b><?php echo e(now()->format('d/m/Y')); ?></b></span></td>

                    </tr>
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">Puntaje</td>
                    </tr>
                    
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;" width="28%">CONDICIÓN FÍSICA</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px" width="40%">Buena</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" width="16%"><?php echo e($valor4); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Regular</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor3); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Pobre</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor2); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Muy Mala</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor1); ?></td>
                    </tr>
                    
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">ESTADO MENTAL</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Orientado</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor4); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Apático</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor3); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Confuso</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor2); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Inconsciente</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor1); ?></td>
                    </tr>
                    
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">ACTIVIDAD</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Deambula</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor4); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Deambula con Ayuda</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor3); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Cama/Silla</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor2); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Encamado</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor1); ?></td>
                    </tr>
                    
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">MOVILIDAD</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Total</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor4); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Disminuida</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor3); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Muy Limitada</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor2); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Inmóvil</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor1); ?></td>
                    </tr>
                    
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">INCONTINENCIA</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Control</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor4); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Incontinencia Ocasional</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor3); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Urinaria</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor2); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Urinaria - Fecal</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($valor1); ?></td>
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
                        <td colspan="2" width="50%" height="20px" style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>PUNTAJE</b></td>
                        <td rowspan="4" width="50%" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>Nota:</b> En pacientes con agitación psicomotriz de inmediato ser considerado puntaje alto</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">3 a Más</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">Alto Riesgo</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">1 a 2</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">Mediano</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">0</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">Bajo Riesgo</td>
                    </tr>
                </table>
            </td>
            <td>
                <table width="99%" style="border: 1px solid black; border-collapse: collapse; margin-left: auto;">
                    
                    <tr>
                        <td colspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px"><b>PUNTAJE</b></td>
                    </tr>
                    <tr>
                        <td width="20%" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">5 a 11</td>
                        <td width="80%" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;">Alto Riesgo</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">12 a 14</td>
                        <td colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;">Evidente Riesgo de Úlcera/Posible Formación</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">0</td>
                        <td colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;">Bajo Riesgo</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    <br> <br> <br> <br> <br> <br> <br> <br><br> <br> <br> <br> <br>
    <table width="40%" style="border: 1px solid black; border-collapse: collapse; margin-left: 250px; margin-top: -7px;" >
        <tr>
            <td style="text-align: center; vertical-align: bottom; border: 1px solid black;" height="180px">FIRMA Y SELLO DE LA ENFERMERA RESPONSABLE</td>
        </tr>
    </table>

    
            
</body>
</html>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Emergencia\Resources/views/reports/caidasAdultos.blade.php ENDPATH**/ ?>