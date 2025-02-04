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
        $paciente = $escala->atencion->paciente;
        $filiacion = $escala->atencion->DatosAdicionales->SisFiliacion;
        $fecha = $escala->FechaRegistro;
        $fechaFormateada = (new DateTime($fecha))->format('d-m-Y');

        $puntajeDownton = $escala->escalaCaidaDetalle->where('puntajeTotalDownton')->first()->puntajeTotalDownton ?? 0;
        $puntajeNorton = $escala->escalaCaidaDetalle->where('puntajeTotalNorton')->first()->puntajeTotalNorton;
    ?>

    
    <div class="text-center">
        <h2>HOJA DE VALORACIÓN DE RIESGOS DE PACIENTES ADULTOS</h2>
    </div>

    
    
    <table style="border: 1px solid black; border-collapse: collapse;" width="100%">
        <tr>
            <td colspan="6" height="20px" style="vertical-align: middle; border: 1px solid black;">
                <b>Servicio:</b>&nbsp;<?php echo e($escala->atencion->estanciaActual->servicio->Nombre); ?>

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
            <td height="20px" style="vertical-align: middle; border: 1px solid black;"><?php echo e($escala->atencion->paciente->ApellidoPaterno); ?></td>
            <td style="vertical-align: middle; border: 1px solid black;"><?php echo e($escala->atencion->paciente->ApellidoMaterno); ?></td>
            <td style="vertical-align: middle; border: 1px solid black;"><?php echo e($escala->atencion->paciente->PrimerNombre); ?>

                <?php echo e($escala->atencion->paciente->SegundoNombre); ?> <?php echo e($escala->atencion->paciente->TercerNombre); ?>

            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($paciente->EdadText); ?></td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($escala->atencion->CamaEgreso->Codigo); ?></td>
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
                            EVALUACIÓN DE RIESGO DE CAIDAS EN PACIENTES ADULTOS <br>
                            ( <?php echo e($escala->escalaCaidaDetalle->where('nombreDownton')->first()->nombreDownton); ?> )
                        </td>
                    </tr>
                    
                    <tr>
                        <td rowspan="2" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="70px">VARIABLES</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">Fecha: <br>
                            <span style="font-size: 10px;"><b><?php echo e($fechaFormateada); ?></b></span>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">Puntaje</td>
                    </tr>
                    
                    <tr>
                        <td rowspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" width="120px">CAIDAS PREVIAS</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px" width="190px">SI</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('caidasPreviasDownton', 1)->first() ? 1 : '---'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">NO</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('caidasPreviasDownton', 0)->first() ? 0 : '---'); ?>

                        </td>
                    </tr>
                    
                    <tr>
                        <td rowspan="7" style="text-align: center; vertical-align: middle; border: 1px solid black;">USO DE MEDICAMENTOS</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Ninguno</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('usoMedicamentosDownton', 0)->first() ? 0 : '---'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Tranquilizantes/Sedantes</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('usoMedicamentosDownton', 1)->first() ? 1 : '---'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Diuréticos</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('usoMedicamentosDownton', 2)->first() ? 1 : '---'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Hipotensores (No diuréticos)</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('usoMedicamentosDownton', 3)->first() ? 1 : '---'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Antiparkinsorianos</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('usoMedicamentosDownton', 4)->first() ? 1 : '---'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Antidepresivos</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('usoMedicamentosDownton', 5)->first() ? 1 : '---'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Otros Medicamentos</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('usoMedicamentosDownton', 6)->first() ? 1 : '---'); ?>

                        </td>
                    </tr>
                    
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">DÉFICIT SENSORIAL</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Ninguno</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('deficitSensorialDownton', 0)->first() ? 0 : '---'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Alteraciones Visuales</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('deficitSensorialDownton', 1)->first() ? 1 : '---'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Alteraciones Auditivas</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('deficitSensorialDownton', 2)->first() ? 1 : '---'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Extremidades (ICTUS)</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('deficitSensorialDownton', 3)->first() ? 1 : '---'); ?>

                        </td>
                    </tr>
                    
                    <tr>
                        <td rowspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;">ESTADO MENTAL</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Orientado</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('estadoMentalDownton', 0)->first() ? 0 : '---'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Confuso</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('estadoMentalDownton', 1)->first() ? 1 : '---'); ?>

                        </td>
                    </tr>
                    
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">DEAMBULACIÓN</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Normal</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('deambulacionDownton', 0)->first() ? 0 : '---'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Segura con Ayuda</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('deambulacionDownton', 1)->first() ? 1 : '---'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Insegura con Ayuda/Sin Ayuda</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('deambulacionDownton', 2)->first() ? 1 : '---'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px">No Deambula</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('deambulacionDownton', 3)->first() ? 1 : '---'); ?>

                        </td>
                    </tr>
                    
                    <tr>
                        <td colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="35px">PUNTAJE OBTENIDO</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <span style="font-size: 15px"><b><?php echo e($puntajeDownton); ?></b></span>
                        </td>
                    </tr>
                </table>
            </td>
            <td>
                <table width="99%" style="border: 1px solid black; border-collapse: collapse; margin-left: auto;">
                    <tr>
                        <td colspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="35px">
                            VALORACIÓN DE RIESGO DE ÚLCERAS POR PRESIÓN <br>
                            ( <?php echo e($escala->escalaCaidaDetalle->where('nombreNorton')->first()->nombreNorton); ?> )
                        </td>
                    </tr>
                    
                    <tr>
                        <td rowspan="2" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="70px">VARIABLES</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">Fecha: <br>
                            <span style="font-size: 10px;"><b><?php echo e($fechaFormateada); ?></b></span>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px">Puntaje</td>
                    </tr>
                    
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;" width="28%">CONDICIÓN FÍSICA</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px" width="40%">Buena</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" width="16%">
                            <?php echo e($escala->escalaCaidaDetalle->where('condicionFisicaNorton', 4)->first() ? 4 : '---'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Regular</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('condicionFisicaNorton', 3)->first() ? 3 : '---'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Pobre</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('condicionFisicaNorton', 2)->first() ? 2 : '---'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Muy Mala</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('condicionFisicaNorton', 1)->first() ? 1 : '---'); ?>

                        </td>
                    </tr>
                    
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">ESTADO MENTAL</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Orientado</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('estadoMentalNorton', 4)->first() ? 4 : '---'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Apático</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('estadoMentalNorton', 3)->first() ? 3 : '---'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Confuso</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('estadoMentalNorton', 2)->first() ? 2 : '---'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Inconsciente</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('estadoMentalNorton', 1)->first() ? 1 : '---'); ?>

                        </td>
                    </tr>
                    
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">ACTIVIDAD</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Deambula</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('actividadNorton', 4)->first() ? 4 : '---'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Deambula con Ayuda</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('actividadNorton', 3)->first() ? 3 : '---'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Cama/Silla</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('actividadNorton', 2)->first() ? 2 : '---'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Encamado</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('actividadNorton', 1)->first() ? 1 : '---'); ?>

                        </td>
                    </tr>
                    
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">MOVILIDAD</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Total</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('movilidadNorton', 4)->first() ? 4 : '---'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Disminuida</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('movilidadNorton', 3)->first() ? 3 : '---'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Muy Limitada</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('movilidadNorton', 2)->first() ? 2 : '---'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Inmóvil</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('movilidadNorton', 1)->first() ? 1 : '---'); ?>

                        </td>
                    </tr>
                    
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">INCONTINENCIA</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Control</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('incontinenciaNorton', 4)->first() ? 4 : '---'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Incontinencia Ocasional</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('incontinenciaNorton', 3)->first() ? 3 : '---'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Urinaria</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('incontinenciaNorton', 2)->first() ? 2 : '---'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="15px">Urinaria - Fecal</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <?php echo e($escala->escalaCaidaDetalle->where('incontinenciaNorton', 1)->first() ? 1 : '---'); ?>

                        </td>
                    </tr>
                    
                    <tr>
                        <td colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="35px">PUNTAJE OBTENIDO</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <span style="font-size: 15px"><b><?php echo e($puntajeNorton); ?></b></span>
                        </td>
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
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;
                        <?php if($puntajeDownton >= 3): ?> background-color: #FF0000;<?php endif; ?>" height="20px">3 a Más</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;
                        <?php if($puntajeDownton >= 3): ?> background-color: #FF0000;<?php endif; ?>" height="20px">Alto Riesgo</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;
                        <?php if($puntajeDownton == 2 || $puntajeDownton == 1): ?> background-color: #FFA600;<?php endif; ?>" height="20px">1 a 2</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;
                        <?php if($puntajeDownton == 2 || $puntajeDownton == 1): ?> background-color: #FFA600;<?php endif; ?>" height="20px">Mediano</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;
                        <?php if($puntajeDownton == 0): ?> background-color: #1ac43f;<?php endif; ?>" height="20px">0</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;
                        <?php if($puntajeDownton == 0): ?> background-color: #1ac43f;<?php endif; ?>" height="20px">Bajo Riesgo</td>
                    </tr>
                </table>
            </td>
            <td>
                <table width="99%" style="border: 1px solid black; border-collapse: collapse; margin-left: auto;">
                    
                    <tr>
                        <td colspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="20px"><b>PUNTAJE</b></td>
                    </tr>
                    <tr>
                        <td width="20%" style="text-align: center; vertical-align: middle; border: 1px solid black;
                        <?php if($puntajeNorton <=11): ?> background-color: #FF0000;<?php endif; ?>" height="20px">5 a 11</td>
                        <td width="80%" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;
                        <?php if($puntajeNorton <=11): ?> background-color: #FF0000;<?php endif; ?>">Alto Riesgo</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;
                        <?php if($puntajeNorton <= 14 && $puntajeNorton >=12): ?> background-color: #FFA600;<?php endif; ?>" height="20px">12 a 14</td>
                        <td colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;
                        <?php if($puntajeNorton <= 14 && $puntajeNorton >=12): ?> background-color: #FFA600;<?php endif; ?>">Evidente Riesgo de Úlcera/Posible Formación</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;
                        <?php if($puntajeNorton >= 15): ?> background-color: #1ac43f;<?php endif; ?>" height="20px">15 a más</td>
                        <td colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;
                        <?php if($puntajeNorton >= 15): ?> background-color: #1ac43f;<?php endif; ?>">Bajo Riesgo</td>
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
<?php /**PATH C:\laragon\www\pakamuros\Modules/Enfermeria\Resources/views/reports/riesgocaidas/caidasAdultos.blade.php ENDPATH**/ ?>