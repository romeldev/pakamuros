


<?php $__env->startSection('title'); ?>
    Receta Medica
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<style>
    @page  { margin: 20px; }
    body { margin: 10px; }

    body {
        font-size: 12px !important;
    }

</style>

<?php

    $receta->load([
        'Detalles.Diagnostico',
        'Detalles.Item',
    ]);

    $paciente = $receta->paciente;

    $atencion = $receta->Atencion;

    $codigoAsegurado = $atencion->DatosAdicionales->SisFiliacion->CodigoAsegurado;

    $servicio = null;

    if($atencion->IdTipoServicio == 1){ // consulta externa
        $servicio = $receta->Servicio;
    }

    if(in_array($atencion->IdTipoServicio,[2,3])){ // emergencia y hospi
        $servicio = $receta->Evolucion->Servicio;
    }
    $logoHospital = logoHospital('base64');

    $diagnosticos = $receta->Detalles->pluck('Diagnostico')->unique('Codigo')->values();
    ($headerPage = \App\Helpers\PDFHelper::getDatosEncabezadoPdf())


?>
    <div class="row">
        <div class="col-xs-7">
            <div class="panel panel-default">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-xs-4">
                            <?php if($logoHospital): ?>
                                <img src="<?php echo e($logoHospital); ?>" alt="Logo" height="60px" style="margin-top: -10px;">
                            <?php endif; ?>
                        </div>
                        
                            <div  class="col-xs-8 d-flex flex-column justify-content-center" style="font-size: 12px; text-align: right;">
                            <strong class="title"><?php echo e($headerPage->nombre_establecimiento); ?></strong> <br>
                            <span class="">RUC: <?php echo e($headerPage->ruc); ?></span> <br>
                            
                            <span class="single-line;" style="white-space: nowrap;  margin-left: -55px;"><?php echo e($headerPage->direccion); ?></span> <br>
                        </div>
                        
                        
                    </div><br>

                    <div class="row">
                        <div class="col-xs-12 text-bold text-center">
                            RECETA ÚNICA ESTANDARIZADA
                        </div>
                        <div class="col-xs-12 text-bold text-center">
                            <span class="receta-codigo">N° <?php echo e($receta->idReceta); ?></span>
                        </div>
                    </div>

                    <div class="row mt-20">
                        <div class="col-xs-6">
                            <b>Paciente:</b> <?php echo e($paciente->ApellidosNombres); ?> <br>
                            <b>F.Nacimiento:</b> <?php echo e($paciente->FechaNacimiento? $receta->Paciente->FechaNacimiento->format('d/m/Y') : ''); ?><br>
                            <b>Edad:</b> <?php echo e($paciente->FechaNacimiento ? \Carbon\Carbon::parse($paciente->FechaNacimiento)->age . ' años' : ''); ?><br>

                            <b><?php echo e($paciente->DocIdentidad->Descripcion); ?>:</b> <?php echo e($paciente->NroDocumento); ?> <br>
                            <b>Historia:</b> <?php echo e($paciente->NroHistoriaClinica); ?> <br>
                            <b>Cuenta:</b> <?php echo e($atencion->IdCuenta); ?>

                        </div>
                        <div class="col-xs-6">
                            <b>Financiamiento:</b> <?php echo e($atencion->FuenteFinanciamiento->Descripcion); ?> <br>
                            <b>Atencion:</b> <?php echo e($atencion->TipoServicio->Descripcion); ?> <br>
                            <b>Consultorio:</b> <?php echo e($servicio->Nombre); ?> <br>
                            <b>Código del SIS:</b> <?php echo e($codigoAsegurado); ?> <br>
                            <b>N° FUA Atención:</b>
                        </div>
                    </div>

                    <div class="row mt-20">
                        <div class="col-xs-12">
                            <table class="table table-condensed table-bordered" style="margin-bottom: 5px;">
                                <thead>
                                    <tr style="background: #2B547D; color: white">
                                        <td class="th-center">N°</td>
                                        <td class="th-center">DX</td>
                                        <td class="th-center">CÓDIGO</td>
                                        <td class="th-center">DESCRIPCIÓN</td>
                                        
                                        <td class="th-center">CONCENTRACIÓN</td>
                                        <td class="th-center">FF</td>
                                        <td class="th-center">CANT</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $receta->Detalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr class="text-center">
                                            <td><?php echo e($key+1); ?></td>
                                            <td><?php echo e($detalle->Diagnostico->Codigo); ?></td>
                                            <td><?php echo e($detalle->Item->Codigo); ?></td>
                                            <td class="text-left"><?php echo e($detalle->Item->Denominacion); ?></td>
                                            <td><?php echo e($detalle->Item->Concentracion); ?></td>
                                            <td><?php echo e($detalle->Item->FormaFarmaceutica); ?></td>
                                            <td><?php echo e($detalle->CantidadPedida); ?></td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="row mt-20">
                        <div class="col-xs-12 text-cursive">
                            <b>Diagnósticos:</b>
                            <ol style="padding: 0; margin:0; list-style-type: none;">
                                <?php $__currentLoopData = $diagnosticos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $dx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($dx->Codigo); ?>: <?php echo e($dx->Descripcion); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ol>
                        </div>
                    </div>

                    <div class="row mt-20">
                        <div class="col-xs-12 text-bold">
                            Datos del Acompañante o Personal de Salud: <br>
                            <br>
                            <hr class="sign-line">
                            <br>
                        </div>
                    </div>

                    <div class="row mt-20">
                        <div class="col-xs-4 text-bold text-center">
                            <hr class="sign-line">
                            <?php echo e($receta->Medico->Empleado->ApellidosNombres); ?> <br>
                            N° Colegiatura: <?php echo e($receta->Medico->Colegiatura); ?>

                        </div>
                        <div class="col-xs-4 text-bold text-center">
                            <hr class="sign-line">
                            Responsable de Farmacia
                            
                        </div>
                        <div class="col-xs-4 text-bold text-center">
                            <hr class="sign-line">
                            Firma del Padre o Apoderado
                            
                        </div>
                    </div>

                    <div class="row" style="margin-top: 20px;">
                        <div class="col-xs-6">Fecha de Atencion: <?php echo e($receta->FechaReceta->format('d/m/Y')); ?></div>
                        <div class="col-xs-6 text-right">Valida Hasta: <?php echo e($receta->fechaVigencia->format('d/m/Y')); ?></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xs-5">
            <div class="panel panel-default">
                <div class="panel-body">

                    <div class="row d-flex align-items-center">
                        <div class="col-xs-4" >
                            <?php if($logoHospital): ?>
                            <img src="<?php echo e($logoHospital); ?>" alt="Logo" height="40px" style="margin-top: -10px;">
                        <?php endif; ?>
                        </div>
                        <div class="col-xs-8 d-flex flex-column justify-content-center" style="font-size: 9px; text-align: right;">
                            <strong class="title " ><?php echo e($headerPage->nombre_establecimiento); ?></strong> <br>
                            <span >RUC: <?php echo e($headerPage->ruc); ?></span> <br>
                            <span class="single-line" style="white-space: nowrap;  font-size: 8px"><?php echo e($headerPage->direccion); ?></span> <br>
                        </div>
                    </div>

                    <div class="row mt-20">
                        <div class="col-xs-12 text-bold text-center">
                            RECETA ÚNICA ESTANDARIZADA
                        </div>
                        <div class="col-xs-12 text-bold text-center" >
                            <span class="receta-codigo" >N° <?php echo e($receta->idReceta); ?></span>
                        </div>
                        <div class="col-xs-12 text-bold text-center" style="margin-top: 10px;">
                            <span class="title-indicaciones">INDICACIONES</span>
                        </div>
                    </div>

                    <div class="row mt-20">
                        <div class="col-xs-12">
                            <b>Paciente:</b> <?php echo e($paciente->ApellidosNombres); ?>

                        </div>
                    </div>
                    <?php if($receta->RecetaInterna): ?>
                        <br><br>
                        <div class="col-xs-12 text-bold text-center">
                            RECETA RÁPIDA
                        </div>
                    <?php else: ?>
                        <div class="row mt-20">
                            <div class="col-xs-12">
                                <span class="text-bold">Medicamentos: </span>
                                <ol style="padding-left: 14px;">
                                    <?php $__currentLoopData = $receta->Detalles->where('Item.TipoProducto', 0); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><?php echo e($detalle->Indicacion); ?></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ol>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xs-12 text-center text-bold" style="margin-top: 50px">
                                <span class="firma">
                                    <?php echo e($receta->Medico->Empleado->ApellidosNombres); ?>

                                </span>
                                <br>
                                N° Colegiatura: <?php echo e($receta->Medico->Colegiatura); ?>

                            </div>
                        </div>

                        <div class="row mt-20">
                            <div class="col-xs-6">Fecha indicada: <?php echo e($receta->FechaReceta->format('d/m/Y')); ?></div>
                            <div class="col-xs-6 text-right">Valida Hasta: <?php echo e($receta->fechaVigencia->format('d/m/Y')); ?></div>
                        </div>
                    <?php endif; ?>
                </div>       
            </div>
        </div>
    </div>

    <style>
        body {
            color: #2B547D;
            /* color de texto */

        }

        .title-indicaciones {
            background: #2B547D;
            padding: 5px;
            color: white;
        }

        .digesa-container {
            display: flex;
        }

        .digesa-logo {
            border: 2px solid #2B547D;
            width: 40px;
            height: 35px;
        }

        .digesa-text {
            color: #2B547D;
            /* texto en negrita */
            font-weight: bold;
            /* texto centrado */
            text-align: center;
            /* tamaño de texto */
            font-size: 8px;
            /* ocupa el espacio restante */
            flex: 1;
        }

        .receta-codigo {
            font-size: 20px;
            font-weight: bold;
            color: #C8915E;
        }

        .th-center {
            text-align: center;
            /* alinear texto verticalmente al centro en un <th>*/
            vertical-align: middle !important;
            font-weight: bold;
        }

        .firma {
            border-top: 1px solid #2B547D;
            padding-top: 5px;
        }

        .mt-20 {
            margin-top: 20px;
        }

        .sign-line {
            border-top: 1px solid #2B547D;
        },

    </style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emergencia::layouts.bootstrap', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\developer\laravel\pakamuros\Modules/Common\Resources/views/reports/receta/medicamentos.blade.php ENDPATH**/ ?>