<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Escala de Silverman</title>

    
    
    <link rel="stylesheet" href="<?php echo e(asset('css/oficio.css')); ?>">
    
</head>
<body>
    <?php
        $paciente = $escaladetalle->atencion->paciente;
        $filiacion = $escaladetalle->atencion->DatosAdicionales->SisFiliacion;
        $fecha = $escaladetalle->FechaRegistro;
        $fechaFormateada = (new DateTime($fecha))->format('d-m-Y');

        $puntajeSilverman = optional($escaladetalle->escalaDetalles->where('IdSubescala', 10)->first())->Puntaje;
    ?>

    
    <div class="text-center">
        <h2>TEST DE SILVERMAN</h2>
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
                            EVALUACIÓN PARA LA DIFICULTAD RESPIRATORIA <br>
                            TEST DE SILVERMAN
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
                        <td rowspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;" width="200px">QUEJIDO RESPIRATORIO</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px" width="400px">
                            Audible sin estetoscopio
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 42
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 42);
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
                            Audible con estetoscopio
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 42
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 42);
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
                            Ausente
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 42
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 42);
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
                        <td rowspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;">ALETEO NASAL</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Marcado
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 43
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 43);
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
                            Mínimo
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 43
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 43);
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
                            Ausente
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 43
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 43);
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
                        <td rowspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;">TIRAJE INTERCOSTAL</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Marcado
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 44
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 44);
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
                            Apenas visible
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 44
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 44);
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
                            Ausente
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 44
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 44);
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
                        <td rowspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;">RETRACCIÓN ESTERNAL</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Marcado
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 45
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 45);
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
                            Apenas visible
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 45
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 45);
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
                            Ausente
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 45
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 45);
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
                        <td rowspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black;">DISOCIACIÓN TORÁCICO-ABDOMINAL</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Discordancia
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 46
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 46);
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
                            Hundimiento del tórax y el abdomen
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 46
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 46);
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
                            Sincronizado
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 46
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 46);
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
                            <span style="font-size: 15px"><b><?php echo e($puntajeSilverman); ?></b></span>
                        </td>
                    </tr>

    </table>
    <br> <br>
    <table style="border: 1px solid black; border-collapse: collapse; margin-left: 0;" width="100%">
        
        <tr>
            <td colspan="2" width="50%" height="20px" style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>PUNTAJE</b></td>
            <td rowspan="4" width="50%" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>Nota:</b>
                Aplicado a recién nacidos para determinar su capacidad respiratoria.
            </td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            <?php if($puntajeSilverman <= 3): ?> background-color: #1ac43f;<?php endif; ?>" height="20px">3 a menos</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            <?php if($puntajeSilverman <= 3): ?> background-color: #1ac43f;<?php endif; ?>" height="20px">Dificultad respiratoria leve</td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            <?php if($puntajeSilverman >= 4 && $puntajeSilverman <= 6): ?> background-color: #FFA600;<?php endif; ?>" height="20px">Entre 4 y 6</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            <?php if($puntajeSilverman >= 4 && $puntajeSilverman <= 6): ?> background-color: #FFA600;<?php endif; ?>" height="20px">Dificultad respiratoria moderada</td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            <?php if($puntajeSilverman >= 7): ?> background-color: #FF0000;<?php endif; ?>" height="20px">7 a Más</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            <?php if($puntajeSilverman >= 7): ?> background-color: #FF0000;<?php endif; ?>" height="20px">Dificultad respiratoria severa</td>
        </tr>
    </table>
    <br> <br> <br> <br> <br> <br> <br> <br>
    <table width="40%" style="border: 1px solid black; border-collapse: collapse; margin-left: 250px; margin-top: -4px;" >
        <tr>
            <td style="text-align: center; vertical-align: bottom; border: 1px solid black;" height="180px">FIRMA Y SELLO DE LA ENFERMERA RESPONSABLE</td>
        </tr>
    </table>
</body>
</html>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Enfermeria\Resources/views/reports/escalas/silverman/silverman.blade.php ENDPATH**/ ?>