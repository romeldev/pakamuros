<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Evolucion</title>

    
    <link rel="stylesheet" href="<?php echo e(asset('css/oficio.css')); ?>">
    
</head>
<body>
    <?php
        $filiacion = $atencion->DatosAdicionales->SisFiliacion;
        $paciente = $atencion->paciente;
        $triaje = $atencion->triajeIngreso;

        $sv = $evolucion->SignoVital;

        $historia = $atencion->historiaEmergencia;

        $ef = $evolucion->ExamenFisico;

        $diagnosticos = $evolucion->EvolucionDiagnosticos;

        $examenes = $evolucion->RecetasDetallesServ;

        $medicamentos = $evolucion->RecetasDetallesFarm;

        $prescripciones = $evolucion->PrescripcionItems;

        $interconsultas = $evolucion->Interconsultas;

        $procedimientos = $evolucion->Procedimientos;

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
    <!-- DIAGNÓSTICOS -->
    <div>
        <div class="text-bold mb-1">DIAGNÓSTICOS</div>
        <ul class="list">
            <?php $__currentLoopData = $diagnosticos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e("{$item->Diagnostico->Codigo} - {$item->Diagnostico->Descripcion} ({$item->SubClasificacionDx->Descripcion})"); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>

    <br>
    
    <div>
        <div class="text-bold mb-1">1. ANAMNESIS</div>
        <div class="text-justify">Subjetivo: <?php echo e($evolucion->Subjetivo); ?></div>
    </div>

    <br>
    
    <div>
        <div class="text-bold mb-1">2. EXAMEN FÍSICO</div>
        <ul class="list">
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
    
    <div>
        <div class="text-bold mb-1">3. APRECIACIÓN</div>
        <div class="text-justify"><?php echo e($evolucion->Apreciacion); ?></div>
    </div>

    <br>
    
    <div>
        <div class="text-bold mb-1">4. PLAN</div>
        
        <div>
            <div class="text-bold">Indicaciones:</div>
            <ul class="list">
                <?php $__currentLoopData = $prescripciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($item); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        
        
        
        <div>
            <div class="text-bold">Examenes auxiliares:</div>
            <ul class="list">
                <?php $__currentLoopData = $examenes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e("{$item->Item->Codigo} - {$item->Item->Nombre} x{$item->CantidadPedida} ({$item->RecetaServ->PuntoCarga->Descripcion} )"); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        
        <div>
            <div class="text-bold">Interconsultas:</div>
            <ul class="list">
                <?php $__currentLoopData = $interconsultas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e("{$item->EspecialidadSolicitada->Nombre} - Motivo: {$item->MotivoInterconsulta->Descripcion}"); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        
        <div>
            <div class="text-bold">Procedimientos:</div>
            <ul class="list">
                <?php $__currentLoopData = $procedimientos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e("{$item->Producto->Codigo} - {$item->Producto->Nombre} (DX: {$item->Diagnostico->codigo})"); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>

    </div>

    <!-- DESTINO -->
    <?php if($esUltimaEvolucion && $atencion->FechaEgreso): ?>
    <br>
    <div>
        <span class="text-bold">DESTINO DE EGRESADO: </span> <?php echo e($atencion->DestinoAtencion->Descripcion); ?>

        <br>
        <span class="text-bold">FECHA ALTA: </span> <?php echo e($atencion->FechaEgreso? $atencion->FechaHoraEgreso->format('d/m/Y H:i') : ''); ?>

    </div>
    <?php endif; ?>
    
    <br>
    
    <!-- RESPONSABLE -->
    
</body>
</html>
<?php /**PATH D:\developer\laravel\pakamuros\Modules/Emergencia\Resources/views/reports/evolucion.blade.php ENDPATH**/ ?>