<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tratamiento</title>

    
    <link rel="stylesheet" href="<?php echo e(asset('css/oficio.css')); ?>">
    
</head>
<body>
    <?php
        $filiacion = $atencion->DatosAdicionales->SisFiliacion;
        $paciente = $atencion->paciente;
        $triaje = $atencion->triajeIngreso;

        $sv = $evolucion->SignoVital;

        $prescripciones = $evolucion->PrescripcionItems;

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
    
    <div>
        <div class="text-bold mb-1">TRATAMIENTO</div>
        
        <div style="margin-left: 10px;">
            <!--div class="text-bold">Indicaciones:</div-->
            <ul class="list">
                <?php $__currentLoopData = $prescripciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($item); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>

    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Emergencia\Resources/views/reports/prescripcion.blade.php ENDPATH**/ ?>