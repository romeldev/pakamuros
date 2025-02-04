<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?php echo e($tipoServicio == 'H' ? 'HOSPITALIZACIÓN' : 'EMERGENCIA'); ?> <?php echo e($filtro == 'I' ? 'INGRESOS' : 'EGRESOS'); ?></title>
</head>
<body>

    <?php
    use Carbon\Carbon;
    ?>
    <table width="100%">
        <thead>
            <tr>
                <th colspan="32" align="center"><strong><?php echo e($tipoServicio == 'H' ? 'HOSPITALIZACIÓN' : 'EMERGENCIA'); ?> <?php echo e($filtro == 'I' ? 'INGRESOS' : 'EGRESOS'); ?>  [ DESDE :<?php echo e($fechaInicio); ?> HASTA : <?php echo e($fechaFin); ?> ]</strong></th>
            </tr>
            <tr>
               <th colspan="31"></th>
               <th colspan="8" rowspan="2">DX Ingresos</th>
               <th colspan="8" rowspan="2">DX Egresos</th> 
               <th colspan="40">Transferencias</th> 
               <th colspan="8" rowspan="2">Diagnósticos Transferencias</th>
            </tr>
            <tr>
                <th colspan="31"></th>
                <?php $__currentLoopData = range(1,8); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <th colspan="5"><strong>T. 0<?php echo e($item); ?></strong></th>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tr>
            <tr>
                <th><strong>#</strong></th>
                <th><strong>Nro Cuenta</strong></th>
                <th><strong>Nro Archivo</strong></th>
                <th><strong>Nro Historia</strong></th>
                <th><strong>Apellido Paterno</strong></th>
                <th><strong>Apellido Materno</strong></th>
                <th><strong>Primer Nombre</strong></th>
                <th><strong>Sexo</strong></th>
                <th><strong>Edad Aten.</strong></th>
                <th><strong>TipoEdad</strong></th>
                <th><strong>Departamento</strong></th>
                <th><strong>Provincia</strong></th>
                <th><strong>Distrito</strong></th>
                <th><strong>Centro Poblado</strong></th>
                <th><strong>Fuente Financiamiento</strong></th>
                <th><strong>Fecha Ingreso</strong></th>
                <th><strong>Hora Ingreso</strong></th>
                <th><strong>Fecha Egreso</strong></th>
                <th><strong>Hora Egreso</strong></th>
                <th><strong>Condición de Alta</strong></th>
                <th><strong>Servicio Ingreso</strong></th>
                <th><strong>Servicio Egreso</strong></th>
                <th><strong>Tipo Alta</strong></th>
                <th><strong>Usuario Digitación</strong></th>
                <th><strong>Fecha Digitación</strong></th>
                <th><strong>Gravedad</strong></th>
                <th><strong>Presión</strong></th>
                <th><strong>Temperatura</strong></th>
                <th><strong>Saturación</strong></th>
                <th><strong>Frec. Respitatoria</strong></th>
                <th><strong>Frec. Cardiaca</strong></th>
                <!-- DX INGRESOS -->
                <?php $__currentLoopData = range(1,8); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <th><strong>DX 0<?php echo e($item); ?></strong></th>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <!-- DX EGRESOS -->
                <?php $__currentLoopData = range(1,8); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <th><strong>DX 0<?php echo e($item); ?></strong></th>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                 <!-- TRANSFERENCIAS -->
                <?php $__currentLoopData = range(1,8); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <th><strong>Servicio</strong></th>
                    <th><strong>F. Ingreso</strong></th>
                    <th><strong>F. Egreso</strong></th>
                    <th><strong>Medico Deriva</strong></th>
                    <th><strong>Medico Recibe</strong></th>
                    
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <!-- TRANSFERENCIAS DX -->
                <?php $__currentLoopData = range(1,8); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <th><strong>DX 0<?php echo e($item); ?></strong></th>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $atenciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $atencion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                <tr>
                    <td><?php echo e($key+1); ?></td>
                    <td><?php echo e($atencion->IdCuentaAtencion); ?></td>
                    <td><?php echo e($atencion->paciente->NroHistoriaClinica); ?></td>
                    <td><?php echo e($atencion->paciente->NroDocumento); ?></td>
                    <td><?php echo e($atencion->paciente->ApellidoPaterno); ?></td>
                    <td><?php echo e($atencion->paciente->ApellidoMaterno); ?></td>
                    <td><?php echo e($atencion->paciente->PrimerNombre); ?></td>
                    <td><?php echo e($atencion->paciente->sexo->Descripcion); ?></td>
                    <td><?php echo e($atencion->Edad); ?></td>
                    <td><?php echo e($atencion->TipoEdad->Codigo); ?></td>
                    <td><?php echo e($atencion->paciente->distritoDomicilio->provincia->departamento->Nombre); ?></td>
                    <td><?php echo e($atencion->paciente->distritoDomicilio->provincia->Nombre); ?></td>
                    <td><?php echo e($atencion->paciente->distritoDomicilio->Nombre); ?></td>
                    <td><?php echo e($atencion->paciente->centroPobladoProcedencia->Nombre); ?></td>
                    <td><?php echo e($atencion->fuenteFinanciamiento->Descripcion); ?></td>
                    <td><?php echo e(Carbon::parse($atencion->FechaIngreso)->format('d-m-Y')); ?></td>
                    <td><?php echo e(Carbon::parse($atencion->HoraIngreso)->format('H:i:s')); ?></td>
                    <td><?php echo e($atencion->FechaEgreso ? Carbon::parse($atencion->FechaEgreso)->format('d-m-Y') : ''); ?></td>
                    <td><?php echo e($atencion->FechaEgreso ? Carbon::parse($atencion->HoraEgreso)->format('H:i:s') : ''); ?></td>
                    <td><?php echo e($atencion->CondicionAlta->Descripcion); ?></td>
                    <td><?php echo e($atencion->servicioIngreso->Nombre); ?></td>
                    <td><?php echo e($atencion->FechaEgreso ? $atencion->servicioEgreso->Nombre : ''); ?></td>
                    <td><?php echo e($atencion->tipoAlta->Descripcion); ?></td>
                    <td><?php echo e($atencion->cuenta->usuarioCrea->ApellidoPaterno); ?> <?php echo e($atencion->cuenta->usuarioCrea->ApellidoMaterno); ?> <?php echo e($atencion->cuenta->usuarioCrea->Nombres); ?></td>
                    <td><?php echo e(Carbon::parse($atencion->cuenta->FechaCreacion)->format('d-m-Y H:i:s')); ?></td>
                    <td><?php echo e($atencion->gravedad->Descripcion); ?></td>
                    <?php if($tipoServicio == 'H'): ?>
                        <td><?php echo e($atencion->atencionCe->TriajePresion); ?></td>
                        <td><?php echo e($atencion->atencionCe->TriajeTemperatura); ?></td>
                        <td><?php echo e($atencion->atencionCe->TriajeSaturacion); ?></td>
                        <td><?php echo e($atencion->atencionCe->TriajeFrecRespiratoria); ?></td>
                        <td><?php echo e($atencion->atencionCe->TriajeFrecCardiaca); ?></td>
                    <?php else: ?>
                        <?php if($filtro == 'I'): ?>
                            <td><?php echo e($atencion->triajeIngreso->signosVitales->Presion); ?></td>
                            <td><?php echo e($atencion->triajeIngreso->signosVitales->Temp); ?></td>
                            <td><?php echo e($atencion->triajeIngreso->signosVitales->Sato2); ?></td>
                            <td><?php echo e($atencion->triajeIngreso->signosVitales->Fr); ?></td>
                            <td><?php echo e($atencion->triajeIngreso->signosVitales->Fc); ?></td>
                        <?php else: ?>
                            <td><?php echo e($atencion->ultimosSignosVitalesEnf->Presion); ?></td>
                            <td><?php echo e($atencion->ultimosSignosVitalesEnf->Temp); ?></td>
                            <td><?php echo e($atencion->ultimosSignosVitalesEnf->Sato2); ?></td>
                            <td><?php echo e($atencion->ultimosSignosVitalesEnf->Fr); ?></td>
                            <td><?php echo e($atencion->ultimosSignosVitalesEnf->Fc); ?></td> 
                        <?php endif; ?>
                        
                    <?php endif; ?>

                    <!-- DX INGRESO -->
                    <?php $__currentLoopData = range(0,7); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td>    
                            <?php if( isset($atencion->AtencionDiagnosticosIngreso[$index])): ?>
                                <?php echo e($atencion->DiagnosticosIngreso[$index]->diagnostico->CodigoCIE10); ?>

                            <?php endif; ?> 
                        </td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <!-- DX EGRESO -->
                    <?php $__currentLoopData = range(0,7); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td>    
                            <?php if( isset($atencion->AtencionDiagnosticosEgreso[$index])): ?>
                                <?php echo e($atencion->DiagnosticosEgreso[$index]->diagnostico->CodigoCIE10); ?>

                            <?php endif; ?> 
                        </td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <!-- TRANSFERENCIA -->
                    <?php $__currentLoopData = range(0,7); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td>    
                            <?php if( isset($atencion->Estancias[$index])): ?>
                                <?php echo e($atencion->Estancias[$index]->servicio->Nombre); ?>

                            <?php endif; ?> 
                        </td>
                        <td>
                            <?php if( isset($atencion->Estancias[$index])): ?>
                                <?php echo e($atencion->Estancias[$index]->FechaHoraOcupacion ? Carbon::parse($atencion->Estancias[$index]->FechaHoraOcupacion)->format('d-m-Y H:i:s') : ''); ?>

                            <?php endif; ?> 
                        </td>
                        <td>
                            <?php if( isset($atencion->Estancias[$index])): ?>
                                <?php echo e($atencion->Estancias[$index]->FechaHoraDesocupacion ? Carbon::parse($atencion->Estancias[$index]->FechaHoraDesocupacion)->format('d-m-Y H:i:s') : ''); ?>

                            <?php endif; ?> 
                        </td>
                        <td>
                            <?php if( isset($atencion->Estancias[$index])): ?>
                                <?php
                                    $medicoDeriva = $atencion->Estancias[$index]->medicoEnvia->empleado
                                ?>
                                <?php echo e($medicoDeriva->ApellidoPaterno. ' '.$medicoDeriva->ApellidoMaterno.' '.$medicoDeriva->Nombres); ?>

                            <?php endif; ?> 
                        </td>
                        <td>
                            <?php if( isset($atencion->Estancias[$index])): ?>
                                <?php
                                    $medicoRecibe = $atencion->Estancias[$index]->medicoRecibe->empleado
                                ?>
                                <?php echo e($medicoRecibe->ApellidoPaterno. ' '.$medicoRecibe->ApellidoMaterno.' '.$medicoRecibe->Nombres); ?>

                            <?php endif; ?> 
                        </td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <!-- DX TRANSFERENCIA -->
                    <?php $__currentLoopData = range(0,7); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td>    
                            <?php if(isset($atencion->Estancias[$index])): ?>
                                <?php echo e($atencion->Estancias[$index]->diagnostico->CodigoCIE10); ?>

                            <?php endif; ?>  
                        </td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </tr>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</body>
</html><?php /**PATH C:\laragon\www\pakamuros\Modules/Emergencia\Resources/views/reports/diagnostico/reportExcel.blade.php ENDPATH**/ ?>