<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Riesgos de Caidas</title>

    
    
    <link rel="stylesheet" href="<?php echo e(asset('css/oficio.css')); ?>">
    
</head>
<body>
    <?php
        $paciente = $atencion->paciente;
        $filiacion = $atencion->DatosAdicionales->SisFiliacion;

        $diagnosticosIngreso = $atencion->AtencionDiagnosticosIngreso;
        $diagnosticosEgreso = $atencion->AtencionDiagnosticosEgreso;

    ?>

    
    <div class="text-center">
        <h2>CAIDAS</h2>
    </div>

    
    
    <table border="0" width="100%">
        <tr>
            <td width="50%">
                <table class="table table-condensed">
                    <tr>
                        <td class="text-bold" width="80px;">Cuenta</td>
                        <td><?php echo e($atencion->IdCuenta); ?></td>
                    </tr>
                    <tr>
                        <td class="text-bold">F.Ingreso:</td>
                        <td><?php echo e($atencion->FechaHoraIngreso->format('d/m/Y H:i')); ?></td>
                    </tr>
                    <tr>
                        <td class="text-bold">Servicio:</td>
                        <td><?php echo e($atencion->ServicioEgreso->Nombre); ?></td>

                    </tr>
                    <tr>
                        <td class="text-bold">F.Alta:</td>
                        <td><?php echo e($atencion->FechaHoraEgreso? $atencion->FechaHoraEgreso->format('d/m/Y H:i'): ''); ?></td>
                    </tr>
                    <tr>
                        <td class="text-bold">Estancia:</td>
                        <td><?php echo e($atencion->calTiempoEstancia()); ?> Horas</td>
                    </tr>
                    <tr>
                        <td class="text-bold">Financ.:</td>
                        <td><?php echo e($atencion->FuenteFinanciamiento->Descripcion); ?></td>
                    </tr>
                    <?php if($atencion->IdCamaEgreso): ?>
                        <tr>
                            <td class="text-bold">Cama:</td>
                            <td><?php echo e($atencion->CamaEgreso->Codigo); ?></td>
                        </tr>
                    <?php endif; ?>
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
                        <td><?php echo e($paciente->NumeroHistoria); ?></td>
                    </tr>
                    <tr>
                        <td class="text-bold" width="100px;">N° Archivo:</td>
                        <td><?php echo e($paciente->NumeroArchivo); ?></td>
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
                        <td class="text-bold">Afiliación:</td>
                        <td><?php echo e($filiacion->CodigoAsegurado); ?></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <br>
    <!-- DIAGNÓSTICOS DE INGRESO -->
    <div>
        <div class="text-bold mb-1">DIAGNÓSTICOS INGRESO</div>
        <ul class="list">
            <?php $__currentLoopData = $diagnosticosIngreso; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e("{$item->Diagnostico->Codigo} - {$item->Diagnostico->Descripcion} ({$item->SubClasificacionDx->Descripcion})"); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>

    <br>
    <!-- RESUMEN ENFERMEDAD ACTUAL -->
    <div>
        <div class="text-bold">RESUMEN ENFERMEDAD ACTUAL:</div>
        <div class="text-justify">
            
            <?php echo nl2br(e($atencion->DatosAdicionalesAlta->EnfermedadActual)); ?>

        </div>
    </div>

    <br>
    <!-- RECOMENDACIONES Y TRATAMIENTO -->
    <div>
        <div class="text-bold">RECOMENDACIONES Y TRATAMIENTO:</div>
        <div class="text-justify">
            
            <?php echo nl2br(e($atencion->DatosAdicionalesAlta->RecomendacionesyTratamiento)); ?>

        </div>
    </div>

    <br>
    <!-- DIAGNÓSTICOS DE EGRESO -->
    <div>
        <div class="text-bold mb-1">DIAGNÓSTICOS DE EGRESO</div>
        <ul class="list">
            <?php $__currentLoopData = $diagnosticosEgreso; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e("{$item->Diagnostico->Codigo} - {$item->Diagnostico->Descripcion} ({$item->SubClasificacionDx->Descripcion})"); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>

    <br>
    <!-- PRONÓSTICO Y EVOLUCIÓN -->
    <div>
        <div class="text-bold">PRONÓSTICO Y EVOLUCIÓN:</div>
        <div class="text-justify">
            
            <?php echo nl2br(e($atencion->DatosAdicionalesAlta->Pronostico)); ?>

        </div>
    </div>

    <br>
    <!-- DESTINO -->
    <div>
        <span class="text-bold">DESTINO DE EGRESADO: </span> <?php echo e($atencion->DestinoAtencion->Descripcion); ?>

        <br>
        <br>
        <span class="text-bold">FECHA ALTA: </span> <?php echo e($atencion->FechaEgreso? $atencion->FechaHoraEgreso->format('d/m/Y H:i') : ''); ?>

    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Emergencia\Resources/views/reports/caidas.blade.php ENDPATH**/ ?>