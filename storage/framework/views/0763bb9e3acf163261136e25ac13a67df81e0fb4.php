<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Escala de Glasgow</title>

    
    
    <link rel="stylesheet" href="<?php echo e(asset('css/oficio.css')); ?>">
    
</head>
<body>
    <?php
        $paciente = $escaladetalle->atencion->paciente;
        $filiacion = $escaladetalle->atencion->DatosAdicionales->SisFiliacion;
        $fecha = $escaladetalle->FechaRegistro;
        $fechaFormateada = (new DateTime($fecha))->format('d-m-Y');

        $puntajeGlasgow = optional($escaladetalle->escalaDetalles->where('IdSubescala', 7)->first())->Puntaje;
    ?>

    
    <div class="text-center">
        <h2>ESCALA DE COMA DE GLASGOW</h2>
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
                            EVALUACIÓN DE NIVEL DE CONCIENCIA <br>
                            ESCALA DE COMA DE GLASGOW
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
                        <td rowspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black;" width="200px">OCULAR</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px" width="400px">
                            Espontánea
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 31
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 31);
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
                            Estímulo verbal
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 31
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 31);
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
                            Al Dolor
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 31
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 31);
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
                            No hay apertura ocular
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 31
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 31);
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
                        <td rowspan="5" style="text-align: center; vertical-align: middle; border: 1px solid black;">VERBAL</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Orientada, conversa
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 32
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 32);
                                ?>

                                <?php if($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 5): ?>
                                    <?php echo e($campoDiagnostico->valorCampo->Valor); ?>

                                <?php else: ?>
                                    <?php echo e(null); ?>

                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Desorientada, confusa
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 32
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 32);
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
                            Palabras inapropiadas
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 32
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 32);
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
                            Sonidos incomprensibles
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 32
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 32);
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
                            No respuesta verbal
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 32
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 32);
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
                        <td rowspan="6" style="text-align: center; vertical-align: middle; border: 1px solid black;">MOTORA</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Obedece órdenes
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 33
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 33);
                                ?>

                                <?php if($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 6): ?>
                                    <?php echo e($campoDiagnostico->valorCampo->Valor); ?>

                                <?php else: ?>
                                    <?php echo e(null); ?>

                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Localiza dolor
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 33
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 33);
                                ?>

                                <?php if($campoDiagnostico && optional($campoDiagnostico->valorCampo)->Valor == 5): ?>
                                    <?php echo e($campoDiagnostico->valorCampo->Valor); ?>

                                <?php else: ?>
                                    <?php echo e(null); ?>

                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px">
                            Flexión normal (retira)
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 33
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 33);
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
                            Flexión anormal (desorientación)
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 33
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 33);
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
                            Extensión (descerebración)
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 33
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 33);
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
                            No hay respuesta motora
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;">
                             <?php $__currentLoopData = $escaladetalle->escalaDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Buscar en los camposDetalle el que tenga IdCampo == 33
                                    $campoDiagnostico = $detalle->camposDetalle->firstWhere('IdCampo', 33);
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
                            <span style="font-size: 15px"><b><?php echo e($puntajeGlasgow); ?></b></span>
                        </td>
                    </tr>

    </table>
    <br> <br>
    <table style="border: 1px solid black; border-collapse: collapse; margin-left: 0;" width="100%">
        
        <tr>
            <td colspan="2" width="50%" height="20px" style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>PUNTAJE</b></td>
            <td rowspan="4" width="50%" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>Nota:</b>
                Rango de puntos de lesiones. Diagnosticar y tratar trastornos del estado de conciencia, como el COMA.
            </td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            <?php if($puntajeGlasgow >= 14): ?> background-color: #1ac43f;<?php endif; ?>" height="20px">14 a más</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            <?php if($puntajeGlasgow >= 14): ?> background-color: #1ac43f;<?php endif; ?>" height="20px">Lesión Leve</td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            <?php if($puntajeGlasgow >= 9 && $puntajeGlasgow <= 13): ?> background-color: #FFA600;<?php endif; ?>" height="20px">Entre 9 y 13</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            <?php if($puntajeGlasgow >= 9 && $puntajeGlasgow <= 13): ?> background-color: #FFA600;<?php endif; ?>" height="20px">Lesión Moderada</td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            <?php if($puntajeGlasgow <= 8): ?> background-color: #FF0000;<?php endif; ?>" height="20px">8 a Menos</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;
            <?php if($puntajeGlasgow <= 8): ?> background-color: #FF0000;<?php endif; ?>" height="20px">Lesión Grave</td>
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
<?php /**PATH C:\laragon\www\pakamuros\Modules/Enfermeria\Resources/views/reports/escalas/glasgow/glasgow.blade.php ENDPATH**/ ?>