<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Enfermedad</title>

    
    <link rel="stylesheet" href="<?php echo e(asset('css/oficio.css')); ?>">
    
    <style>
        .ml{
            margin-left: 18px
        }
        .cursiva {
            font-style: italic;
        }
    </style>
</head>
<body>
    <?php
        $filiacion = $atencion->DatosAdicionales->SisFiliacion;
        $paciente = $atencion->paciente;

        $sv = $evolucion->SignoVital;

        $ef = $evolucion->ExamenFisico;

        $diagnosticos = $evolucion->EvolucionDiagnosticos;

        $examenes = $evolucion->RecetasDetallesServ;

        //$evoluciones = $atencion->Evoluciones;

        $evolucionCero = $atencion->EvolucionCero;
    ?>

    
    <div class="text-center">
        <h2><?php echo e($title); ?></h2>
    </div>

    <br>
    
    <table border="0" width="100%">
        <tr>
            <td width="50%">
                <table class="table table-condensed">
                    <tr>
                        <td class="text-bold" width="80px;">Cuenta</td>
                        <td><?php echo e($atencion->IdCuenta); ?></td>
                    </tr>
                    <tr>
                        <td class="text-bold">Servicio:</td>
                        <td><?php echo e($evolucion->Servicio->Nombre); ?></td>
                    </tr>
                    <tr>
                        <td class="text-bold">Fecha:</td>
                        <td><?php echo e($evolucion->Fecha->format('d/m/Y H:i')); ?></td>
                    </tr>
                    <tr>
                        <td class="text-bold">Cama:</td>
                        <td><?php echo e($evolucion->Estancia->Cama->Codigo?? '---'); ?></td>
                    </tr>
                    <tr>
                        <td class="text-bold">Financ.</td>
                        <td><?php echo e($atencion->FuenteFinanciamiento->Descripcion); ?></td>
                    </tr>
                </table>
            </td>
            <td width="50%">
                <table class="table table-condensed">
                    <tr>
                        <td class="text-bold" width="100px;">Paciente:</td>
                        <td><?php echo e($paciente->ApellidosNombres); ?></td>
                    </tr>
                    <tr>
                        <td class="text-bold" width="100px;">N° Historia:</td>
                        <td>
                            <?php echo e($paciente->NumeroHistoria); ?>

                            <span style="padding-left: 20px">
                                <b>N° Archivo</b>
                                <?php echo e($paciente->NumeroArchivo); ?>

                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-bold">Sexo:</td>
                        <td><?php echo e($paciente->Sexo->Descripcion); ?></td>
                    </tr>
                    <tr>
                        <td class="text-bold">Edad:</td>
                        <td><?php echo e($paciente->EdadText); ?></td>
                    </tr>
                    <tr>
                        <td class="text-bold">Filiación:</td>
                        <td><?php echo e($filiacion->CodigoAsegurado); ?></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <br>
    
    <div>
        <div class="text-bold mb-1">SIGNOS VITALES</div>
        <table class="table table-border">
            <tr>
                <td class="text-center text-bold">PA</td>
                <td class="text-center text-bold">FC</td>
                <td class="text-center text-bold">FR</td>
                <td class="text-center text-bold">SAT02</td>
                <td class="text-center text-bold">TEMP</td>
                <td class="text-center text-bold">PESO</td>
                <td class="text-center text-bold">TALLA</td>
            </tr>
            <tr>
                <td class="text-center"><?php echo e($sv->Presion? $sv->Presion.' mmHg': ''); ?></td>
                <td class="text-center"><?php echo e($sv->Fc? $sv->Fc.' r.p.m': ''); ?></td>
                <td class="text-center"><?php echo e($sv->Fr? $sv->Fr.' l.p.m': ''); ?></td>
                <td class="text-center"><?php echo e($sv->Sato2? $sv->Sato2.' %': ''); ?></td>
                <td class="text-center"><?php echo e($sv->Temp? $sv->Temp.' °C': ''); ?></td>
                <td class="text-center"><?php echo e($sv->Peso? $sv->Peso.' kg': ''); ?></td>
                <td class="text-center"><?php echo e($sv->Talla? $sv->Talla.' cm': ''); ?></td>
            </tr>
        </table>
    </div>

    <br>

    <!-- Enfermedad actual -->
    <div>
        <div class="text-bold mb-1">1. ENFERMEDAD ACTUAL</div>
        <div class="text-justify ml">
            <?php if($evolucionCero->Motivo): ?>
                <div> <em><strong> Motivo:</strong> </em> <?php echo e($evolucionCero->Motivo); ?></div>
            <?php endif; ?>
            <?php if($evolucionCero->TiempoEnfermedad): ?>
                <div> <em><strong>Tiempo de enfermedad:</strong> </em><?php echo e($evolucionCero->TiempoEnfermedad); ?></div>
            <?php endif; ?>

            <div><?php echo e($evolucionCero->Relato); ?></div>
        </div>
    </div>
    <br>
    <!-- Antecedentes -->
    <div>
        <div class="text-bold mb-1">2. ANTECEDENTES PERSONALES Y FAMILIARES</div>
        <div class="text-justify ml">
            <?php echo e($evolucionCero->Antecedentes); ?>

        </div>
    </div>

    <br>
    
    <div>
        <div class="text-bold mb-1">3. EXAMEN FÍSICO</div>
        <ul class="list ml">
            <?php if($ef['General']): ?>
                <li><b>General</b>: <?php echo e($ef['General']); ?></li>
            <?php endif; ?>
            <?php if($ef['Respiratorio']): ?>
                <li><b>Respiratorio</b>: <?php echo e($ef['Respiratorio']); ?></li>
            <?php endif; ?>
            <?php if($ef['Cardiovascular']): ?>
                <li><b>Cardiovascular</b>: <?php echo e($ef['Cardiovascular']); ?></li>
            <?php endif; ?>
            <?php if($ef['Abdomen']): ?>
                <li><b>Abdomen</b>: <?php echo e($ef['Abdomen']); ?></li>
            <?php endif; ?>
            <?php if($ef['Neurologico']): ?>
                <li><b>Neurológico</b>: <?php echo e($ef['Neurologico']); ?></li>
            <?php endif; ?>
            <?php if($ef['Genitourinario']): ?>
                <li><b>Genitourinario</b>: <?php echo e($ef['Genitourinario']); ?></li>
            <?php endif; ?>
            <?php if($ef['Locomotor']): ?>
                <li><b>Locomotor</b>: <?php echo e($ef['Locomotor']); ?></li>
            <?php endif; ?>
            <?php if($ef['Otros']): ?>
                <li><b>Otros</b>: <?php echo e($ef['Otros']); ?></li>
            <?php endif; ?>
        </ul>
    </div>
    <br>
    <!-- examen fisico -->
    <!--div>
        <div class="text-bold mb-1">EXAMEN CLÍNICO</div>
        <table border="0" width="100%">
            <tr>
                <td>
                    <ul class="list">
                        <li>General : <?php echo e($evolucion->EFGeneral); ?></li>
                        <li>Cardio Vascular : <?php echo e($evolucion->EFCardiovascular); ?></li>
                        <li>Neurológico : <?php echo e($evolucion->EFNeurologico); ?></li>
                        <li>Locomotor : <?php echo e($evolucion->EFLocomotor); ?></li>
                    </ul>
                </td>
                <td>
                    <ul class="list">
                        <li>Respiratorio : <?php echo e($evolucion->EFRespiratorio); ?></li>
                        <li>Abdomen : <?php echo e($evolucion->EFAbdomen); ?></li>
                        <li>Genitourinario : <?php echo e($evolucion->EFGenitourinario); ?></li>
                        <li>Otros : <?php echo e($evolucion->Otros); ?></li>
                    </ul>
                </td>

            </tr>
        </table>
    </div-->

     <!-- EXAMENES AUXILIARES -->
    <div>
        <div class="text-bold mb-1">4. EXÁMENES AUXILIARES</div>
        <ul class="list ml">
            <?php $__currentLoopData = $examenes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $examen): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e("{$examen->Diagnostico->Codigo} - {$examen->Item->Nombre}"); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
    <br>

    <!-- DIAGNÓSTICOS -->
    <div>
        <div class="text-bold mb-1">5. DIAGNÓSTICOS</div>
        <ul class="list ml">
            <?php $__currentLoopData = $diagnosticos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e("{$item->Diagnostico->Codigo} - {$item->Diagnostico->Descripcion} ({$item->SubClasificacionDx->Descripcion})"); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
    <br>
</body>
</html>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Emergencia\Resources/views/reports/enfermedadActual.blade.php ENDPATH**/ ?>