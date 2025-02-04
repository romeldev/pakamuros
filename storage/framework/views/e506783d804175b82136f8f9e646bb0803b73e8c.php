

<?php $__env->startSection('content'); ?>
    <?php
        $datAdic = $atencion->paciente->DatosAdicionales;
        $consulta = $atencion->atencionCe;
        $callbackValStr = function ($item, $len = 80) {
            return strlen($item) > 0 ? $item : str_repeat('_ ', $len);
        };
        $diagnosticos = $atencion->diagnosticos->map(function ($item) {
            return implode('', ['(', $item->Diagnostico->Codigo, '-', $item->SubClasificacionDx->Codigo, ' -', $item->Diagnostico->Descripcion, ')']);
        });
        $diagnosticos_chunk = array_chunk($diagnosticos->toArray(), 2);
    ?>
    <h3 class="text-center">
        <strong>FORMATO DE CONSULTA EXTERNA</strong>
    </h3>
    
    <strong>I. DATOS GENERALES</strong>
    <table width="100%">
        <tr>
            <td width="20%"><strong>FECHA:</strong> <?php echo e($atencion->FechaIngreso->format('d/m/Y')); ?></td>
            <td width="20%"><strong>HORA ATENCION:</strong> <?php echo e($atencion->HoraIngreso); ?></td>
            <td width="20%"><strong>N°HC:</strong> <?php echo e($atencion->paciente->NroDocumento); ?></td>
            <td width="40%">
                <svg viewBox="0 0 230 20" preserveAspectRatio="none">
                    <rect id="check" x="25" y="1" width="20" height="15" stroke="black" fill="withe" />
                    <use xlink:href="#check" transform="translate(100 0)" />
                    <use xlink:href="#check" transform="translate(175 0)" />
                    <text>
                        <tspan x="0" y="12" font-size="10" font-weight="bold">SIS:</tspan>
                        <tspan x="50" y="12" font-size="10" font-weight="bold">PARTICULAR:</tspan>
                        <tspan x="160" y="12" font-size="10" font-weight="bold">OTRO:</tspan>
                        <?php switch($atencion->idFuenteFinanciamiento):
                            case (3): ?>
                                <tspan x="32" y="12" font-size="10" font-weight="bold">X</tspan>
                            <?php break; ?>

                            <?php case (1): ?>
                                <tspan x="131" y="12" font-size="10" font-weight="bold">X</tspan>
                            <?php break; ?>

                            <?php default: ?>
                                <tspan x="205" y="12" font-size="10" font-weight="bold">X</tspan>
                        <?php endswitch; ?>
                    </text>
                </svg>
            </td>
        </tr>
        <tr>
            <td><strong>N°CUENTA:</strong> <?php echo e($atencion->IdCuentaAtencion); ?></td>
            <td><strong>N°ARCHIVO:</strong> <?php echo e($atencion->paciente->NroHistoriaClinica); ?></td>
            <td colspan="3"><strong>PACIENTE:</strong>
                <?php echo e($atencion->paciente->ApellidosNombres); ?>

            </td>

        </tr>
    </table>
    <table>
        <tr>
            <td><strong>EDAD: </strong><?php echo e($atencion->EdadText); ?></td>
            <td class="pl-1"><strong>PESO: </strong><?php echo e($consulta->TriajePeso); ?></td>
            <td class="pl-1"><strong>TALLA: </strong><?php echo e($consulta->TriajeTalla); ?></td>
            <td class="pl-1"><strong>ESPECIALIDAD: </strong><?php echo e($atencion->servicioIngreso->especialidad->Nombre); ?></td>
            <td class="pl-1"><strong>N°REF: </strong><?php echo e($atencion->datosAdicionales->NroReferenciaOrigen); ?></td>
            <td class="pl-1"><strong>EST.DE REF:
                </strong><?php echo e($atencion->datosAdicionales->establecimientoOrigen->Nombre); ?>

            </td>
        </tr>
    </table>
    
    <strong>II. ANAMNESIS</strong> <br>
    <div class="pl-4">
        <strong>ENFERMEDAD ACTUAL</strong>
        <div class="pl-4">
            <strong>Tiempo de enfermedad:</strong>
            <span><?php echo nl2br(e($consulta->CitaMotivoJson->TiempoEnfermedad ?? '')); ?></span><br>
            <span><strong>Motivo de la consulta:</strong>
                <?php echo nl2br(e($consulta->CitaMotivoJson->MotivoConsulta ?? '')); ?></span><br>
            <?php if($atencion->paciente->IdTipoSexo == 2): ?>
                <span><strong>Condición gestante:</strong>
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

                </span><br>
            <?php endif; ?>
            <span><strong>Sintomas y signos principales:</strong>
                <?php echo nl2br(e(optional($consulta->CitaMotivoJson)->Relato)); ?></span><br>
            <span><strong>Funciones fisiológicas:</strong></span><br>
        </div>
        <strong>ANTECEDENTES</strong>
        <div class="pl-4">
            <strong>Personales:</strong>
            <div class="pl-3">
                <span><strong>Quirugicos:</strong> <?php echo e($datAdic->antecedQuirurgico); ?></span><br>
                <span><strong>Patologicos:</strong> <?php echo e($datAdic->antecedPatologico); ?></span><br>
                <span><strong>Alergicos:</strong> <?php echo e($datAdic->antecedAlergico); ?></span><br>
                <span><strong>Obstetrico:</strong> <?php echo e($datAdic->antecedObstetrico); ?></span><br>
                <span><strong>Otros:</strong> <?php echo e($datAdic->antecedentes); ?></span><br>
            </div>
            <span><strong>Familiares:</strong> <?php echo e($datAdic->antecedFamiliar); ?></span><br>
        </div>
    </div><br>
    
    <strong>III. EXAMEN FÍSICO</strong>
    <div class="pl-5">
        <table width="100%">
            <tr class="border-none text-left">
                <td width="40%"><strong>Funciones Vitales</strong> T°: <?php echo e($consulta->TriajeTemperatura); ?></td>
                <td width="15%">P: <?php echo e($consulta->TriajePulso); ?></td>
                <td width="15%">R: <?php echo e($consulta->TriajeFrecRespiratoria); ?></td>
                <td width="20%">P/A: <?php echo e($consulta->TriajePresion); ?></td>
                <td width="10%">SatO: <?php echo e($consulta->TriajeSaturacion); ?></td>
            </tr>
        </table>
        <strong>Examen General:</strong><br>
        <div class="pl-2">
            <span><?php echo e(optional($consulta->CitaExamenClinicoJson)->General); ?></span><br>
        </div>
        <strong>Examen Regional:</strong><br>
        <div class="pl-2">
            <?php $__currentLoopData = array_keys((array) $consulta->CitaExamenClinicoJson); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($key != 'General'): ?>
                    <span> <strong><?php echo e($key); ?>:</strong> <?php echo e($consulta->CitaExamenClinicoJson->$key); ?></span><br>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div><br>
    
    <strong>IV. DIAGNOSTICO</strong>
    <div class="pl-5">
        <table>
            <?php $__currentLoopData = $diagnosticos_chunk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $diagnosticos): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <?php $__currentLoopData = $diagnosticos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $diagnostico): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td width="50%" valign="top"><?php echo e($diagnostico); ?></td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </table>
    </div><br>
    
    <strong>V. PLAN DE TRABAJO</strong>
    <?php
        /*ORDENES MEDICAS*/
        $solicitudes = $atencion->RecetasServ;
        // dd($solicitudes->toArray());
        $procedimientos = $atencion->procedimientos->map(function ($item) {
            $item->Detalles = implode('', ['(', $item->producto->Codigo, ' - ', $item->producto->Nombre, ')']);
            return $item;
        });
        $labSol = $solicitudes->whereIn('IdPuntoCarga', [2, 3]);
        $callback = function ($item) {
            $item->Detalles = $item->Detalles
                ->map(function ($diag) {
                    return implode('', ['(', $diag->item->Codigo, ' - ', $diag->item->Nombre, ')']);
                })
                ->implode(', ');
            return $item;
        };
        $labSol = $labSol->map($callback);
        $labImgs = $solicitudes->whereIn('IdPuntoCarga', [4, 20, 21, 22, 23]);
        $labImgs = $labImgs->map($callback);

        /*OTRAS ORDENES*/
        $otrasSol = $solicitudes->whereNotIn('IdPuntoCarga', [2, 3, 4, 20, 21, 22, 23]);
        $otrasSol = $otrasSol->map($callback);

        /*RECETAS*/
        $recetas = $atencion->RecetasFarm;
        $recetas = $recetas->map(function ($item) {
            $item->Detalles = $item->Detalles->filter(function ($detalle) {
                return $detalle->item->TipoProducto == 0;
            });
            return $item;
        });
        $recetas = $recetas->filter(function ($item) {
            return $item->Detalles->count() > 0;
        });
        /*INTERCONSULTAS*/
        $interconsultas = \Modules\ConsultaExterna\Http\Resources\BothInterconsultaResource::make($atencion)->resolve();
        /*REFERENCIA*/
        $referencia = $atencion->datosAdicionales->establecimientoDestino;
        $referencia = $referencia->Codigo ? "$referencia->Nombre" : '';
    ?>
    <div class="pl-4">
        <strong>EXAMENES DE AYUDA DIAGNOSTICA:</strong>
        <div class="pl-4">
            <strong>Laboratorio (Especifique):</strong>
            <?php $__currentLoopData = $labSol; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <span><?php echo e($value->Detalles); ?></span>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <br>
            <strong>Imágenes (Especifique):</strong>
            <?php $__currentLoopData = $labImgs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <span><?php echo e($value->Detalles); ?></span>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <br>
            <strong>Resultado RX:</strong>
            <span></span><br>
        </div>
        <strong>PROCEDIMIENTOS DE CONSULTA AMBULATORIA:</strong> <br>
        <?php $__currentLoopData = $otrasSol; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <span><?php echo e($value->Detalles); ?></span> <br>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php $__currentLoopData = $procedimientos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <span><?php echo e($value->Detalles); ?></span> <br>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <strong>INTERCONSULTA:</strong><br>
        <table width="100%">
            <?php $__currentLoopData = array_chunk($interconsultas, 2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $rows): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $col): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td width="50%" valign="top">
                            (<?php echo e(collect($col['Diagnosticos'])->implode('CodigoDiagnostico', ', ')); ?> -
                            <?php echo e($col['EspecialidadSolicitada']); ?> - <?php echo e($col['MotivoInterconsulta']); ?>:
                            <?php echo e($col['Resumen']); ?>)
                        </td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </table>
        <strong>SOLICITUDES DE OTROS PROCEDIMIENTOS:</strong><br>
        <table width="100%">
            <?php $__currentLoopData = $atencion->SolicitudesProcedimientos->chunk(2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $rows): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $col): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td width="50%" valign="top">
                            <?php echo e(implode(' ', [
                                '(',
                                $col->Cantidad,
                                ')',
                                $col->producto->Codigo,
                                $col->producto->Nombre,
                                $col->Diagnostico->Codigo,
                                $col->Observacion,
                            ])); ?>

                        </td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </table>
        
        <strong>REFERENCIA A OTRO ESTABLECIMIENTO:</strong><br>
        <span><?php echo e($referencia); ?></span><br>
        <strong>OBSERVACIONES:</strong>
        <span><?php echo e($consulta->CitaObservaciones); ?></span><br>
        <?php if($recetas->count() > 0): ?>
            <strong>TRATAMIENTO:</strong><br>
            <?php $__currentLoopData = $recetas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $receta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <table width="100%">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="35%">MEDICAMENTO</th>
                            <th width="10%">DOSIS</th>
                            <th width="10%">VIA</th>
                            <th width="25%">FRECUENCIA</th>
                            <th width="15%">N° DE DIAS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $receta->Detalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $dosis = $detalle->DosisUnitaria ?? $detalle->dosis->NumeroDosis;
                            ?>
                            <tr>
                                <td align="center" class="border-box"><?php echo e($loop->iteration); ?></td>
                                <td align="left" class="border-box"><?php echo e($detalle->item->Nombre); ?></td>
                                <td align="center" class="border-box"><?php echo e($dosis); ?></td>
                                <td align="center" class="border-box"><?php echo e(optional($detalle->via)->Descripcion); ?></td>
                                <td align="center" class="border-box"><?php echo e($detalle->frecuencia); ?></td>
                                <td align="center" class="border-box"><?php echo e($detalle->DuracionTratamiento); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
        <br>
        <div class="col-12">
            <div class="col-9">
                <strong>HOSPITALIZACIÓN(Especifique el servicio):</strong>
                <?php if($atencion->IdTipoAlta == 6): ?>
                    <span><?php echo e($atencion->servicioEgreso->Nombre ?? ''); ?></span>
                <?php endif; ?>
                <br>
                <div class="col-12">
                    <div class="col-3">
                        <span>PRÓXIMA CITA: <?php echo e($atencion->DatosAdicionales->ProximaCita ? $atencion->DatosAdicionales->ProximaCita->format('d/m/Y'):''); ?></span>
                    </div>
                </div>
                <span>CONTRAREFERENCIA AL ESTABLECIMIENTO DE ORIGEN:</span>
            </div>
            <div class="col-3">
                <?php echo $__env->make('common::signature', [
                    'mssg' => $atencion->medicoIngreso->empleado->ApellidosNombres,
                    'document' => $atencion->medicoIngreso->empleado->DNI,
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\developer\laravel\pakamuros\Modules/ConsultaExterna\Resources/views/reports/atencion/formato.blade.php ENDPATH**/ ?>