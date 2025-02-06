<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Escala de BPS</title>

    
    
    <link rel="stylesheet" href="<?php echo e(asset('css/oficio.css')); ?>">
    
</head>
<body>
    <?php
        $paciente = $escaladetalle->atencion->paciente;
        $filiacion = $escaladetalle->atencion->DatosAdicionales->SisFiliacion;
        $fecha = $escaladetalle->FechaRegistro;
        $fechaFormateada = (new DateTime($fecha))->format('d-m-Y');

        $puntajeBPS = optional($escaladetalle->escalaDetalles->where('IdSubescala', 6)->first())->Puntaje;
    ?>

    
    <div class="text-center">
        <h2>ESCALA DE BPS - BEHAVIORAL PAIN SCORE</h2>
    </div>

    
    
    <table style="border: 1px solid black; border-collapse: collapse;" width="100%">
        <tr>
            <td colspan="6" height="20px" style="vertical-align: middle; border: 1px solid black;">
                <b>Servicio:</b>&nbsp;<?php echo e($escaladetalle->atencion->estanciaActual->servicio->Nombre); ?>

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
            <td height="20px" style="vertical-align: middle; border: 1px solid black;"><?php echo e($escaladetalle->atencion->paciente->ApellidoPaterno); ?></td>
            <td style="vertical-align: middle; border: 1px solid black;"><?php echo e($escaladetalle->atencion->paciente->ApellidoMaterno); ?></td>
            <td style="vertical-align: middle; border: 1px solid black;"><?php echo e($escaladetalle->atencion->paciente->PrimerNombre); ?>

                <?php echo e($escaladetalle->atencion->paciente->SegundoNombre); ?> <?php echo e($escaladetalle->atencion->paciente->TercerNombre); ?>

            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($paciente->EdadText); ?></td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($escaladetalle->atencion->CamaEgreso->Codigo); ?></td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><?php echo e($paciente->NumeroHistoria); ?></td>
        </tr>
    </table>
    <br>
    <table style="border: 1px solid black; border-collapse: collapse; margin-left: 0;" width="100%">
                    <tr>
                        <td colspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="35px">
                            EVALUACIÓN DE DOLOR EXTENDIDO DE PACIENTES <br>
                            ESCALA DE BPS (BEHAVIORAL PAIN SCORE)
                        </td>
                    </tr>
                    
                    <tr>
                        <td rowspan="2" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="59px">VARIABLES</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="25px">Fecha: <br>
                            <span style="font-size: 10px;"><b><?php echo e($fechaFormateada); ?></b></span>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="15px">Puntaje</td>
                    </tr>
                    
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;" width="200px">EXPRESIÓN FACIAL</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px" width="400px">
                            Relajada
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 28
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 28);
                                ?>

                                <?php if($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 4): ?>
                                    <?php echo e($campoDiagnostico->valorCampo->Valor); ?>

                                <?php else: ?>
                                    <?php echo e(null); ?>

                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Parciamente tensa
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 28
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 28);
                                ?>

                                <?php if($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 3): ?>
                                    <?php echo e($campoDiagnostico->valorCampo->Valor); ?>

                                <?php else: ?>
                                    <?php echo e(null); ?>

                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Totalmente tensa
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 28
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 28);
                                ?>

                                <?php if($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 2): ?>
                                    <?php echo e($campoDiagnostico->valorCampo->Valor); ?>

                                <?php else: ?>
                                    <?php echo e(null); ?>

                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Haciendo mueca
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 28
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 28);
                                ?>

                                <?php if($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 1): ?>
                                    <?php echo e($campoDiagnostico->valorCampo->Valor); ?>

                                <?php else: ?>
                                    <?php echo e(null); ?>

                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </td>
                    </tr>

                    
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">MOVIMIENTO DE LOS MIENBROS SUPERIORES</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Relajados
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 29
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 29);
                                ?>

                                <?php if($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 4): ?>
                                    <?php echo e($campoDiagnostico->valorCampo->Valor); ?>

                                <?php else: ?>
                                    <?php echo e(null); ?>

                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Parcialmente flexionados
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 29
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 29);
                                ?>

                                <?php if($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 3): ?>
                                    <?php echo e($campoDiagnostico->valorCampo->Valor); ?>

                                <?php else: ?>
                                    <?php echo e(null); ?>

                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Totalmente flexionados
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 29
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 29);
                                ?>

                                <?php if($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 2): ?>
                                    <?php echo e($campoDiagnostico->valorCampo->Valor); ?>

                                <?php else: ?>
                                    <?php echo e(null); ?>

                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Totalmente contraído
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 29
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 29);
                                ?>

                                <?php if($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 1): ?>
                                    <?php echo e($campoDiagnostico->valorCampo->Valor); ?>

                                <?php else: ?>
                                    <?php echo e(null); ?>

                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </td>
                    </tr>

                    
                    <tr>
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;">VENTILACIÓN MECANICA</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Tolerando movimientos
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 30
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 30);
                                ?>

                                <?php if($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 4): ?>
                                    <?php echo e($campoDiagnostico->valorCampo->Valor); ?>

                                <?php else: ?>
                                    <?php echo e(null); ?>

                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Tosiendo, pero tolerando durante la mayor parte del tiempo
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 30
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 30);
                                ?>

                                <?php if($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 3): ?>
                                    <?php echo e($campoDiagnostico->valorCampo->Valor); ?>

                                <?php else: ?>
                                    <?php echo e(null); ?>

                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Luchando contra el ventilador
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 30
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 30);
                                ?>

                                <?php if($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 2): ?>
                                    <?php echo e($campoDiagnostico->valorCampo->Valor); ?>

                                <?php else: ?>
                                    <?php echo e(null); ?>

                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Imposibilidad de controlar el ventilador
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 30
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 30);
                                ?>

                                <?php if($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 1): ?>
                                    <?php echo e($campoDiagnostico->valorCampo->Valor); ?>

                                <?php else: ?>
                                    <?php echo e(null); ?>

                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </td>
                    </tr>


                    
                    <tr>
                        <td colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="35px">PUNTAJE OBTENIDO</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <span style="font-size: 15px"><b><?php echo e($puntajeBPS); ?></b></span>
                        </td>
                    </tr>

    </table>
    <br> <br>
    <table style="border: 1px solid black; border-collapse: collapse; margin-left: 0;" width="100%">
        
        <tr>
            <td colspan="2" width="50%" height="20px" style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>PUNTAJE</b></td>
            <td rowspan="4" width="50%" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>Nota:</b>
                Graduación del DOLOR
            </td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            <?php if($puntajeBPS <= 5): ?> background-color: #1ac43f;<?php endif; ?>" height="20px">5 a Menos</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            <?php if($puntajeBPS <= 5): ?> background-color: #1ac43f;<?php endif; ?>" height="20px">Objetivo</td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            <?php if($puntajeBPS == 6 || $puntajeBPS == 7): ?> background-color: #FFA600;<?php endif; ?>" height="20px">Entre 6 y 7</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            <?php if($puntajeBPS == 6 || $puntajeBPS == 7): ?> background-color: #FFA600;<?php endif; ?>" height="20px">Presencia de Dolor</td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            <?php if($puntajeBPS >= 8): ?> background-color: #FF0000;<?php endif; ?>" height="20px">8 a Más</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            <?php if($puntajeBPS >= 8): ?> background-color: #FF0000;<?php endif; ?>" height="20px">Dolor Inaceptable</td>
        </tr>
    </table>
    <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br>
    <table width="40%" style="border: 1px solid black; border-collapse: collapse; margin-left: 250px; margin-top: -4px;" >
        <tr>
            <td style="text-align: center; vertical-align: bottom; border: 1px solid black;" height="180px">FIRMA Y SELLO DE LA ENFERMERA RESPONSABLE</td>
        </tr>
    </table>
</body>
</html>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Enfermeria\Resources/views/reports/escalas/bps/bps.blade.php ENDPATH**/ ?>