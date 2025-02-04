<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>HISTORIA - CE</title>

    <link rel="stylesheet" href="<?php echo e(asset('css/oficio.css')); ?>">
    
</head>

<body>
    <?php
        $filiacion = $atencion->DatosAdicionales->SisFiliacion;
        $paciente = $atencion->paciente;
        $datosAdicionales = $atencion->DatosAdicionales;

        $consulta = $atencion->AtencionCe;
        $ef = $atencion->AtencionCe;

        $medicamentos = $atencion->RecetasFarm->pluck('Detalles')->flatten()->where('Item.TipoProducto', 0);
        $procedimientos = $atencion->Procedimientos;

        $interconsultas = $atencion->AtencionInterconsultas;
        $interconsultasOld = $atencion->SolicitudesEspecialidades->where('IdEstado', 1)->unique('IdEspecialidad');
    ?>

    
    <div class="text-center">
        <div style="font-size: 22px;" class="text-bold">HISTORIA CLÍNICA DE CONSULTA EXTERNA</div>
    </div>

    <ol class="list list-bold-marker">
        
        <li>
            <div class="text-bold">FILIACIÓN</div>
            <div>
                <table border="0" width="100%">
                    <tr>
                        <td width="50%">
                            <table class="table table-condensed">
                                <tr>
                                    <td class="text-bold" width="100px;">Cuenta:</td>
                                    <td><?php echo e($atencion->IdCuenta); ?></td>
                                </tr>
                                <tr>
                                    <td class="text-bold">Fecha:</td>
                                    <td><?php echo e($atencion->FechaIngreso->format('d/m/Y')); ?></td>
                                </tr>
                                <tr>
                                    <td class="text-bold">Consultorio:</td>
                                    <td><?php echo e($atencion->ServicioIngreso->Nombre); ?></td>
                                </tr>
                                <tr>
                                    <td class="text-bold">Financ:</td>
                                    <td><?php echo e($atencion->FuenteFinanciamiento->Descripcion); ?></td>
                                </tr>
                            </table>
                        </td>
                        <td width="50%">
                            <table class="table table-condensed">
                                <tr>
                                    <td class="text-bold" width="100px;">Paciente</td>
                                    <td><?php echo e($paciente->ApellidosNombres); ?></td>
                                </tr>
                                <tr>
                                    <td class="text-bold">N° Historia</td>
                                    <td>
                                        <?php echo e($paciente->NumeroHistoria); ?>

                                        <span style="padding-left: 20px">
                                            <b>N° Archivo</b>
                                            <?php echo e($paciente->NumeroArchivo); ?>

                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-bold">Sexo</td>
                                    <td>
                                        <?php echo e($paciente->Sexo->Descripcion); ?>

                                        <span style="padding-left: 20px">
                                            <b>Edad</b>
                                            <?php echo e($atencion->EdadText); ?>

                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-bold">Filiación</td>
                                    <td><?php echo e($filiacion->CodigoAsegurado); ?></td>
                                </tr>
                            </table>
                        </td>
                    </tr>
            
                    <?php if($atencion->Origen->Codigo==='R'): ?>
                        <tr>
                            <td colspan="2">
                                <label>
                                    <strong>Establecimiento de referencia:</strong>
                                    <span><?php echo e($datosAdicionales->EstablecimientoOrigen->Nombre); ?></span>
                                </label>
                                <label style="margin-left: 20px;">
                                    <strong>N° de referencia:</strong>
                                    <span><?php echo e($datosAdicionales->NroReferenciaOrigen); ?></span>
                                </label>
                            </td>
                        </tr>
                    <?php endif; ?>
                </table>
            </div>
        </li>
        
        <li style="margin-top: 12px;">
            <div class="text-bold">ENFERMEDAD ACTUAL</div>
            <div>
                <div>
                    <b>Motivo de consulta:</b> <?php echo e($consulta->CitaMotivoJson->MotivoConsulta?? ''); ?>

                </div>
                <div>
                    <b>Tiempo de efermedad:</b> <?php echo e($consulta->CitaMotivoJson->TiempoEnfermedad?? ''); ?>

                </div>
                <div>
                    <b>Síntomas y signos:</b> <?php echo e($consulta->CitaMotivoJson->Relato?? ''); ?>

                </div>
                <div>
                    <b>Funciones biológicas:</b> <?php echo e($consulta->CitaMotivoJson->FuncionesBiologicas?? ''); ?>

                </div>

                <?php if($atencion->paciente->IdTipoSexo == 2): ?>
                    <div>
                        <strong>Condición gestante:</strong>
                        <?php echo e(implode(' ', [
                            '(',
                            $atencion->condicionMaterna->Descripcion,
                            ') Fecha Probable de Parto: ',
                            $atencion->FechaProbableParto ? $atencion->FechaProbableParto->format('d-m-Y') : '',
                            '/ Altura Uterina: ',
                            $atencion->AlturaUterina,
                            '/ Edad Gestacional: ',
                            $atencion->EdadGestacionalSemanas ?? 0,
                            'semanas',
                            $atencion->EdadGestacionalDias ?? 0,
                            'días',
                        ])); ?>

                    </div>
                <?php endif; ?>
            </div>
        </li>
        
        <li style="margin-top: 12px;">
            <div class="text-bold">ANTECEDENTES</div>
            <div>
                <?php
                    $antecedentes = $paciente->DatosAdicionales->AntecedentesArray;
                    $antFamiliares = $antecedentes['familiares'] ?? '';
                    $antPersonales = $antecedentes;
                    unset($antPersonales['familiares']);

                ?>
                <ul class="list-none">
                    <?php if(count($antPersonales) > 0): ?>
                        <li>
                            <div class="text-bold">Personales:</div>
                            <ul class="list">
                                <?php if(isset($antPersonales['quirurgicos'])): ?>
                                    <li>
                                        <label>Quirúrgicos:</label>
                                        <span><?php echo e($antPersonales['quirurgicos']); ?></span>
                                    </li>
                                <?php endif; ?>
                                <?php if(isset($antPersonales['patologicos'])): ?>
                                    <li>
                                        <label>Patológicos:</label>
                                        <span><?php echo e($antPersonales['patologicos']); ?></span>
                                    </li>
                                <?php endif; ?>
                                <?php if(isset($antPersonales['alergicos'])): ?>
                                    <li>
                                        <label>Alérgicos:</label>
                                        <span><?php echo e($antPersonales['alergicos']); ?></span>
                                    </li>
                                <?php endif; ?>
                                <?php if(isset($antPersonales['obstetricos'])): ?>
                                    <li>
                                        <label>Obstétricos:</label>
                                        <span><?php echo e($antPersonales['obstetricos']); ?></span>
                                    </li>
                                <?php endif; ?>
                                <?php if(isset($antPersonales['otros'])): ?>
                                    <li>
                                        <label>Otros:</label>
                                        <span><?php echo e($antPersonales['otros']); ?></span>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </li>
                    <?php endif; ?>

                    <?php if($antFamiliares): ?>
                        <li>
                            <b>Familiares:</b> <?php echo e($antFamiliares); ?>

                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </li>
        
        <li style="margin-top: 12px;">
            <div class="text-bold">EXAMEN FÍSICO</div>
            <div>
                <?php
                    $triaje = $atencion->AtencionCe;
                    $examen = (array) $consulta->CitaExamenClinicoJson;
                    $examenGeneral = trim($examen['General'] ?? '');
                    $examenRegional = $examen;
                    unset($examenRegional['General']);

                    // dd($examenRegional);
                ?>
                <ul class="list-none">
                    <?php if($examenGeneral): ?>
                        <li>
                            <span class="text-bold">General:</span>
                            <?php echo e($examenGeneral); ?>

                        </li>
                    <?php endif; ?>

                    <?php if($triaje->TriajeFecha): ?>
                        <li>
                            <b>Signos vitales:</b>
                            <span>
                                <?php if($triaje->TriajeTemperatura): ?>
                                    <label style="margin-right: 16px">T: <?php echo e($triaje->TriajeTemperatura); ?>°C</label>
                                <?php endif; ?>
                                <?php if($triaje->TriajePulso): ?>
                                    <label style="margin-right: 16px">P: <?php echo e($triaje->TriajePulso); ?> lpm</label>
                                <?php endif; ?>
                                <?php if($triaje->TriajeFrecRespiratoria): ?>
                                    <label style="margin-right: 16px">FR: <?php echo e($triaje->TriajeFrecRespiratoria); ?> rpm</label>
                                <?php endif; ?>
                                <?php if($triaje->TriajePresion): ?>
                                    <label style="margin-right: 16px">PA: <?php echo e($triaje->TriajePresion); ?> mmHg</label>
                                <?php endif; ?>
                                <?php if($triaje->TriajeSaturacion): ?>
                                    <label style="margin-right: 16px">SatO2: <?php echo e($triaje->TriajeSaturacion); ?> %</label>
                                <?php endif; ?>
                            </span>
                        </li>
                    <?php endif; ?>
        
                    <?php if(count($examenRegional) > 0): ?>
                        <li>
                            <div class="text-bold">Regional:</div>
                            <ul class="list">
                                <?php if($value = trim($examenRegional['Cardiovascular']?? '')): ?>
                                    <li>Cardiovascular: <?php echo e($value); ?></li>
                                <?php endif; ?>
                                <?php if($value = trim($examenRegional['Respiratorio']?? '')): ?>
                                    <li>Respiratorio: <?php echo e($value); ?></li>
                                <?php endif; ?>
                                <?php if($value = trim($examenRegional['Abdomen']?? '')): ?>
                                    <li>Gastrointestinal: <?php echo e($value); ?></li>
                                <?php endif; ?>
                                <?php if($value = trim($examenRegional['Neurologico']?? '')): ?>
                                    <li>Neurológico: <?php echo e($value); ?></li>
                                <?php endif; ?>
                                <?php if($value = trim($examenRegional['Genitourinario']?? '')): ?>
                                    <li>Genitourinario: <?php echo e($value); ?></li>
                                <?php endif; ?>
                                <?php if($value = trim($examenRegional['Locomotor']?? '')): ?>
                                    <li>Locomotor: <?php echo e($value); ?></li>
                                <?php endif; ?>
                                <?php if($value = trim($examenRegional['Otros']?? '')): ?>
                                    <li>Otros: <?php echo e($value); ?></li>
                                <?php endif; ?>
                            </ul>




                            
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </li>
        
        <li style="margin-top: 12px;">
            <div class="text-bold">DIAGNÓSTICOS</div>
            <div>
                <ul class="list">
                    <?php $__currentLoopData = $atencion->AtencionDiagnosticos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e("{$item->Diagnostico->Codigo} - {$item->Diagnostico->Descripcion} ({$item->SubClasificacionDx->Descripcion})"); ?>

                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </li>
        
        <li style="margin-top: 12px;">
            <div class="text-bold">TRATAMIENTO</div>
            <div>
                <?php
                    $recetasServ = $atencion->RecetasServ;
                    $labDetalles = $recetasServ
                        ->whereIn('IdPuntoCarga', [2, 3])
                        ->pluck('Detalles')
                        ->flatten();

                    $imgDetalles = $recetasServ
                        ->whereIn('IdPuntoCarga', [4, 20, 21, 22, 23])
                        ->pluck('Detalles')
                        ->flatten();

                    $otrDetalles = $recetasServ
                        ->whereNotIn('IdPuntoCarga', [2, 3, 4, 20, 21, 22, 23])
                        ->pluck('Detalles')
                        ->flatten();
                ?>

                <ul class="list-none">
                    <?php if($medicamentos->count()): ?>
                        <li>
                            <div class="text-bold">Medicamentos</div>
                            <ol class="list">
                                <?php $__currentLoopData = $medicamentos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($detalle->Indicacion2); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ol>
                        </li>
                    <?php endif; ?>
                    <?php if($labDetalles->count()): ?>
                        <li>
                            <div class="text-bold">Laboratorio</div>
                            <ol class="list-none">
                                <?php $__currentLoopData = $labDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($detalle->Producto->Codigo); ?> - <?php echo e($detalle->Producto->Nombre); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ol>
                        </li>
                    <?php endif; ?>
                    <?php if($imgDetalles->count()): ?>
                        <li>
                            <div class="text-bold">Imagenología</div>
                            <ol class="list-none">
                                <?php $__currentLoopData = $imgDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($detalle->Producto->Codigo); ?> - <?php echo e($detalle->Producto->Nombre); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ol>
                        </li>
                    <?php endif; ?>
                    <?php if($medicamentos->count()): ?>
                        <li>
                            <div class="text-bold">Otros procedimientos</div>
                            <ol class="list-none">
                                <?php $__currentLoopData = $otrDetalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($detalle->Producto->Codigo); ?> - <?php echo e($detalle->Producto->Nombre); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ol>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </li>
        
        <li style="margin-top: 12px;">
            <div class="text-bold">PROCEDIMIENTOS OPERATIVOS</div>
            <div>
                <ul class="list-none">
                    <?php $__currentLoopData = $procedimientos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($detalle->Producto->Codigo); ?> - <?php echo e($detalle->Producto->Nombre); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </li>
        
        <li style="margin-top: 12px;">
            <div class="text-bold">INTERCONSULTAS</div>
            <div>
                <?php if($interconsultas->count() || $interconsultasOld->count()): ?>
                    <div>
                        <?php if($interconsultas->count()): ?>
                            <ul class="list-none">
                                <?php $__currentLoopData = $interconsultas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $interconsulta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $dxCodigo = $interconsulta->InterconsultaDiagnosticos
                                            ->pluck('Diagnostico.Codigo')
                                            ->implode(', ');
                                    ?>
                                    <li>
                                        <?php echo e($interconsulta->EspecialidadSolicitada->Nombre); ?>

                                        - <?php echo e($interconsulta->EspecialidadSolicitada->Nombre); ?>

                                        - <?php echo e($interconsulta->MotivoInterconsulta->Descripcion); ?>

                                        - <?php echo e($interconsulta->Resumen); ?>

                                        <span class="text-cursive">(Dx. <?php echo e($dxCodigo); ?>)</span>
                                    </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        <?php endif; ?>
                        
                        <?php if($interconsultasOld->count()): ?>
                            <ul style="margin: 0; padding-left: 0px; list-style: none;">
                                <?php $__currentLoopData = $interconsultasOld; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $interconsulta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li>
                                        (Dx. <?php echo e($interconsulta->Diagnostico->Codigo); ?>)
                                        <?php echo e($interconsulta->Especialidad->Nombre); ?>

                                        - <?php echo e($interconsulta->motivo); ?>

                                    </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </li>
        
        <li style="margin-top: 12px;">
            <div class="text-bold">PRÓXIMA CITA</div>
            <div>
                <div>
                    <b>Destino: </b> <?php echo e($atencion->DestinoAtencion->Descripcion); ?>

                </div>
                <div>
                    <?php if($atencion->DestinoAtencion->Codigo === 'C'): ?>
                        <div>
                            <strong>Contrareferencia al establecimiento: </strong>
                            <span><?php echo e($datosAdicionales->EstablecimientoDestino->Nombre); ?></span>
                        </div>
                        <?php if($datosAdicionales->NroReferenciaDestino): ?>
                            <div>
                                <strong>N° de contrareferencia: </strong>
                                <span><?php echo e($datosAdicionales->NroReferenciaDestino); ?></span>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                    <?php if($atencion->DestinoAtencion->Codigo === 'R'): ?>
                        <div>
                            <strong>Referencia al establecimiento: </strong>
                            <span><?php echo e($datosAdicionales->EstablecimientoDestino->Nombre); ?></span>
                        </div>
                        <?php if($datosAdicionales->NroReferenciaDestino): ?>
                            <div>
                                <strong>N° de referencia: </strong>
                                <span><?php echo e($datosAdicionales->NroReferenciaDestino); ?></span>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                    <?php if($atencion->DestinoAtencion->Codigo === 'I'): ?>
                        <?php if($datosAdicionales->ProximaCita): ?>
                            <div>
                                <strong>Fecha proxima cita: </strong>
                                <span><?php echo e($datosAdicionales->ProximaCita->format('d/m/Y')); ?></span>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                    <?php if($atencion->DestinoAtencion->Codigo === 'H'): ?>
                        <div>
                            <strong>Servicio de hospitalización: </strong>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </li>
    </ol>

    
    <?php if($atencion->AtencionCe->CitaObservaciones): ?>
        <div style="margin-top: 12px;">
            <strong>OBSERVACIONES: </strong>
            <span><?php echo e($atencion->AtencionCe->CitaObservaciones); ?></span>
        </div>
    <?php endif; ?>

    
    <div style="margin-top: 12px;">
        <div class="text-bold">RESPONSABLE DE LA ATENCIÓN</div>
        <div>
            <div>
                <b>Apellidos y nombres:</b> <?php echo e($atencion->MedicoIngreso->Empleado->ApellidosNombres); ?>

            </div>
            <div>
                <label>
                    <b><?php echo e($atencion->MedicoIngreso->Empleado->TipoDocumento->Descripcion); ?>:</b>
                    <?php echo e($atencion->MedicoIngreso->Empleado->NroDocumento); ?>

                </label>

                <?php if($atencion->MedicoIngreso->Colegiatura): ?>
                    <label style="margin-left: 20px;">
                        <b>Colegiatura:</b>
                        <?php echo e($atencion->MedicoIngreso->Colegiatura); ?>

                    </label>
                <?php endif; ?>
                <?php if($atencion->MedicoIngreso->rne): ?>
                    <label style="margin-left: 20px;">
                        <b>RNE:</b>
                        <?php echo e($atencion->MedicoIngreso->rne); ?>

                    </label>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>

</html>
<?php /**PATH D:\developer\laravel\pakamuros\Modules/Reporte\Resources/views/historia-ce/index.blade.php ENDPATH**/ ?>