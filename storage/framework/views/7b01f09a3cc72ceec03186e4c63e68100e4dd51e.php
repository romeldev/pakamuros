<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Papeleta</title>

    
    <link rel="stylesheet" href="<?php echo e(asset('css/oficio.css')); ?>">
    

    <style>
        .firma {
            min-width: 220px;
            /* background: red; */
            display: inline-block;
            border-top: 1px solid black;
            margin-top: 100px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <?php
        $paciente = $atencion->paciente;
        $filiacion = $atencion->DatosAdicionales->SisFiliacion;

        $diagnosticosEgreso = $atencion->AtencionDiagnosticosEgreso;
    ?>

    
    <div class="text-center">
        <h2>PAPELETA DE ALTA</h2>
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
                    <tr>
                        <td class="text-bold">Destino:</td>
                        <td><?php echo e($atencion->DestinoAtencion->Descripcion); ?></td>
                    </tr>
                    <tr>
                        <td class="text-bold">Tipo:</td>
                        <td><?php echo e($atencion->TipoAlta->Descripcion); ?></td>
                    </tr>
                    <tr>
                        <td class="text-bold">Condición:</td>
                        <td><?php echo e($atencion->CondicionAlta->Descripcion); ?></td>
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
                    <tr>
                        <td class="text-bold">
                            <?php if($atencion->AtencionAlta->NroActaDef): ?>
                                N° acta de defuncion:
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($atencion->AtencionAlta->NroActaDef); ?></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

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

    
    <table border="0" width="100%">
        <tr>
            <td class="text-center">
                <span class="firma">Firma y Sello del Médico</span>
            </td>
            <td class="text-center">
                <span class="firma">Firma y Sello de Banco de Sangre</span>
            </td>
        </tr>
        <tr>
            <td class="text-center">
                <span class="firma">Firma y Sello de Farmacia</span>
            </td>
            <td class="text-center">
                <span class="firma">Firma y Sello de Laboratorio</span>
            </td>
        </tr>
        <tr>
            <td class="text-center">
                <span class="firma">Firma y Sello de Imagenología</span>
            </td>
            <td class="text-center">
                <span class="firma">Firma y/o Sello de Otros 1</span>
            </td>
        </tr>
    </table>
</body>
</html>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Emergencia\Resources/views/reports/papeleta.blade.php ENDPATH**/ ?>