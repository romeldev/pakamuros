
<?php
    $atencion = $receta->Atencion;
    $paciente = $atencion->Paciente;
    $diagnosticos = $receta->Diagnosticos;
    $formatCant = function($cant) {
        //formatear a dos digitos, llenar de ceros a la izquierda si es necesario
        return str_pad($cant, 2, '0', STR_PAD_LEFT);
    };

 
                   
    // dd($receta->Medico);

?>
<?php $__env->startSection('documento','SOLICITUD MÉDICA'); ?>
<?php $__env->startSection('puntoCarga',strtoupper($receta->PuntoCarga->Descripcion)); ?>
<?php $__env->startSection('cupo',$receta->idReceta); ?>
<?php $__env->startSection('fecha',$receta->FechaReceta ? $receta->FechaReceta->format('d/m/Y'): null); ?>
<?php $__env->startSection('hora',$receta->FechaReceta ? $receta->FechaReceta->format('h:i A'): null); ?>
<?php $__env->startSection('consultorio', ucwords(mb_convert_case($receta->Servicio->Nombre, MB_CASE_LOWER, "UTF-8"))); ?>
<?php $__env->startSection('medico', ucwords(mb_convert_case($receta->Medico->Empleado->ApellidosNombres, MB_CASE_LOWER, "UTF-8"))); ?>
<?php $__env->startSection('paciente',ucwords(mb_convert_case($atencion->Paciente->ApellidosNombres, MB_CASE_LOWER, "UTF-8"))); ?>
<?php $__env->startSection('edad', $atencion->EdadText); ?>
<?php $__env->startSection('historia',$atencion->Paciente->NumeroHistoria); ?>
<?php $__env->startSection('cuenta',$atencion->IdCuenta); ?>
<?php $__env->startSection('archivo',$atencion->Paciente->NumeroArchivo); ?>
<?php $__env->startSection('financiamiento',$atencion->TipoFinanciamiento->Descripcion); ?>
<?php $__env->startSection('bottom'); ?>
    <div>
        <b>Diagnosticos:</b> <br>
        <div style="margin-left: 10px;">
            <?php $__currentLoopData = $diagnosticos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $diagnostico): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo e($diagnostico->Codigo.' - '.$diagnostico->Descripcion); ?> <br>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <hr class="line">
    <div>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>CPMS</th>
                    <th>DESCRIPCIÓN</th>
                    <th>CANT</th>
                    <th>DX</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $receta->Detalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                    <?php
                        $descrip = $detalle->Item->Nombre;
                        if(strlen($descrip)>100){
                            // $descrip = substr($descrip, 0, 100).'...';
                            $descrip = mb_substr($descrip, 0, 100, 'UTF-8');
                        }
                    ?>                                      
                    <tr>                   
                        <td style="font-size: 14px"><?php echo e($detalle->Item->Codigo); ?></td>
                        <td style="font-size: 14px">                            
                            <?php echo e($descrip); ?><br>
                            <?php echo e(!empty($detalle->observaciones) ?  'OBS: '.$detalle->observaciones : ''); ?>

                        </td>
                        <td style="font-size: 14px" class="text-center"><?php echo e($formatCant($detalle->CantidadPedida)); ?></td>                       
                        <td style="font-size: 14px"><?php echo e($detalle->Diagnostico->Codigo); ?></td>
                    </tr>            
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('mensaje','Conserve su TIKET-CENTRAL'); ?>

<?php echo $__env->make('layouts.ticket.ticket', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\pakamuros\Modules/Emergencia\Resources/views/tickets/receta-serv.blade.php ENDPATH**/ ?>