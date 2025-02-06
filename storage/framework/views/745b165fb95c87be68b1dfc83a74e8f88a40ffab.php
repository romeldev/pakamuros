<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Escala de Aldrete</title>

    
    
    <link rel="stylesheet" href="<?php echo e(asset('css/oficio.css')); ?>">
    
</head>
<body>
    <?php
        $paciente = $escaladetalle->atencion->paciente;
        $filiacion = $escaladetalle->atencion->DatosAdicionales->SisFiliacion;
        $fecha = $escaladetalle->FechaRegistro;
        $fechaFormateada = (new DateTime($fecha))->format('d-m-Y');

        $puntajeAldrete = optional($escaladetalle->escalaDetalles->where('IdSubescala', 5)->first())->Puntaje;
    ?>

    
    <div class="text-center">
        <h2>ESCALA DE ALDRETE</h2>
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
                            EVALUACIÓN DE RECUPERACIÓN DE PACIENTES <br>
                            ESCALA DE ALDRETE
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
                        <td rowspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;" width="200px">ACTIVIDAD MOTORA</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px" width="400px">
                            Posibilidad para mover 4 extremidades de forma espontánea o en respuesta a órdenes
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 23
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 23);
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
                            Posibilidad para mover 2 extremidades de forma espontánea o en respuesta a órdenes
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 23
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 23);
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Imposibilidad para mover algunas de las extremidades espontaneamente o a órdenes
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 23
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 23);
                                ?>

                                <?php if($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 0): ?>
                                    <?php echo e($campoDiagnostico->valorCampo->Valor); ?>

                                <?php else: ?>
                                    <?php echo e(null); ?>

                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </td>
                    </tr>

                    
                    <tr>
                        <td rowspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;">RESPIRACIÓN</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Posibilidad para respirar profundamente y toser frecuentemente
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 24
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 24);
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
                            Disnea o respiración limitada
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 24
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 24);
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Apnea o en ventilación mecánica
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 24
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 24);
                                ?>

                                <?php if($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 0): ?>
                                    <?php echo e($campoDiagnostico->valorCampo->Valor); ?>

                                <?php else: ?>
                                    <?php echo e(null); ?>

                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </td>
                    </tr>

                    
                    <tr>
                        <td rowspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;">CIRCULACIÓN</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Presión arterial < 20% del nivel preanestecico
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 25
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 25);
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
                            Presión arterial 20% - 40 % del nivel preanestésico
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 25
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 25);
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Presión arterial > 40% del nivel preanestésico
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 25
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 25);
                                ?>

                                <?php if($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 0): ?>
                                    <?php echo e($campoDiagnostico->valorCampo->Valor); ?>

                                <?php else: ?>
                                    <?php echo e(null); ?>

                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </td>
                    </tr>

                    
                    <tr>
                        <td rowspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;">CONCIENCIA</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Completamente Despierto
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 26
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 26);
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
                            Responde al llamado
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 26
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 26);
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            No responde al llamado
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 26
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 26);
                                ?>

                                <?php if($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 0): ?>
                                    <?php echo e($campoDiagnostico->valorCampo->Valor); ?>

                                <?php else: ?>
                                    <?php echo e(null); ?>

                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </td>
                    </tr>

                    
                    <tr>
                        <td rowspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;">SATURACIÓN DE OXÍGENO</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Mantiene una saO2 > 92% con aire ambiente
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 27
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 27);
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
                            Necesita O2 para mantener su saO2 > 90%
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 27
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 27);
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
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            SaO2 < 90% con O2 suplementariamente
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 27
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 27);
                                ?>

                                <?php if($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 0): ?>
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
                            <span style="font-size: 15px"><b><?php echo e($puntajeAldrete); ?></b></span>
                        </td>
                    </tr>

    </table>
    <br> <br>
    <table style="border: 1px solid black; border-collapse: collapse; margin-left: 0;">
        
        <tr>
            <td colspan="2" width="50%" height="20px" style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>PUNTAJE</b></td>
            <td rowspan="4" width="50%" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>Nota:</b>
                Si el puntaje es de 9 puntos o más, se puede dar de alta al paciente.
            </td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            <?php if($puntajeAldrete >= 9): ?> background-color: #1ac43f;<?php endif; ?>" height="20px">9 a Más</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            <?php if($puntajeAldrete >= 9): ?> background-color: #1ac43f;<?php endif; ?>" height="20px">Disponible para ALTA</td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            <?php if($puntajeAldrete <= 8): ?> background-color: #FF0000;<?php endif; ?>" height="20px">8 a Menos</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            <?php if($puntajeAldrete <= 8): ?> background-color: #FF0000;<?php endif; ?>" height="20px">NO Disponible para ALTA</td>
        </tr>
    </table>
    <br> <br> <br> <br> <br> <br> <br> <br> <br>
    <table width="40%" style="border: 1px solid black; border-collapse: collapse; margin-left: 250px; margin-top: -7px;" >
        <tr>
            <td style="text-align: center; vertical-align: bottom; border: 1px solid black;" height="180px">FIRMA Y SELLO DE LA ENFERMERA RESPONSABLE</td>
        </tr>
    </table>
</body>
</html>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Enfermeria\Resources/views/reports/escalas/aldrete/aldrete.blade.php ENDPATH**/ ?>