<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Historia de Emergencia</title>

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
        $filiacion = $atencion->DatosAdicionales->SisFiliacion;
        $paciente = $atencion->paciente;
        $triaje = $atencion->triajeIngreso;
        $evolucion = $evoluciones[0];
        $sv = $evolucion->SignoVital;

        $ef = $evolucion->ExamenFisico;

        $diagnosticosIngreso = $evolucion->EvolucionDiagnosticos;

        $examenes = $evolucion->RecetasDetallesServ;

        $medicamentos = $evolucion->RecetasDetallesFarm;
        $prescripciones = $evolucion->PrescripcionItems;

        $interconsultas = $evolucion->Interconsultas;

        $diagnosticosEgreso = $atencion->AtencionDiagnosticosEgreso;

        $procedimientos = $evolucion->Procedimientos;
    ?>

    
    <div class="text-center">
        <h2>HISTORIA CLÍNICA DE EMERGENCIA</h2>
    </div>


    
    <table border="0" width="100%">
        <tr>
            <td width="50%">
                <table class="table table-condensed">
                    <tr>
                        <td class="text-bold" width="170px;">Cuenta</td>
                        <td><?php echo e($atencion->IdCuenta); ?></td>
                    </tr>
                    <tr>
                        <td class="text-bold">Financiamiento</td>
                        <td><?php echo e($atencion->FuenteFinanciamiento->Descripcion); ?></td>
                    </tr>
                    <tr>
                        <td class="text-bold">Apellidos y Nombres</td>
                        <td><?php echo e($paciente->ApellidosNombres); ?></td>
                    </tr>
                    <tr>
                        <td class="text-bold">Fecha Ingreso</td>
                        <td><?php echo e($atencion->FechaIngreso->format('d/m/Y')); ?></td>
                    </tr>
                    <tr>
                        <td class="text-bold">Hora Ingreso</td>
                        <td><?php echo e($atencion->HoraIngreso); ?></td>
                    </tr>
                    <tr>
                        <td class="text-bold">Consultorio Medico</td>
                        <td><?php echo e($atencion->ServicioIngreso->Nombre); ?></td>
                    </tr>
                    <tr>
                        <td class="text-bold">Prioridad</td>
                        <td><?php echo e($atencion->Gravedad->Descripcion); ?></td>
                    </tr>
                    <tr>
                        <td class="text-bold">Acompañante</td>
                        <td><?php echo e($atencion->DatosAdicionales->NombreAcompaniante); ?></td>
                    </tr>
                    <tr>
                        <td class="text-bold">Codigo del asegurado</td>
                        <td><?php echo e($filiacion->CodigoAsegurado); ?></td>
                    </tr>
                </table>
            </td>
            <td width="50%">
                <table class="table table-condensed">
                    <tr>
                        <td class="text-bold" width="100px;">N° Historia</td>
                        <td>
                            <?php echo e($paciente->NumeroHistoria); ?>

                            <span style="padding-left: 20px">
                                <b>N° Archivo</b>
                                <?php echo e($paciente->NumeroArchivo); ?>

                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-bold" width="100px;">N° Archivo:</td>
                        <td><?php echo e($paciente->NumeroArchivo); ?></td>
                    </tr>
                    <tr>
                        <td class="text-bold"><?php echo e($paciente->DocIdentidad->Descripcion); ?></td>
                        <td><?php echo e($paciente->NroDocumento); ?></td>
                    </tr>
                    <tr>
                        <td class="text-bold">Sexo</td>
                        <td><?php echo e($paciente->Sexo->Descripcion); ?></td>
                    </tr>
                    <tr>
                        <td class="text-bold">Edad</td>
                        <td><?php echo e($paciente->EdadText); ?></td>
                    </tr>
                    <tr>
                        <td class="text-bold">F.Nacimiento</td>
                        <td><?php echo e($paciente->FechaNacimiento? $paciente->FechaNacimiento->format('d/m/Y'): null); ?></td>
                    </tr>

                    <tr>
                        <td class="text-bold">Telefono</td>
                        <td><?php echo e($paciente->Telefono); ?></td>
                    </tr>

                    <tr>
                        <td class="text-bold">Ubigeo</td>
                        <td><?php echo e($paciente->UbigeoDomicilio); ?></td>
                    </tr>
                    <tr>
                        <td class="text-bold">C.Poblado</td>
                        <td><?php echo e($paciente->CentroPobladoDomicilio->Nombre); ?></td>
                    </tr>
                    <tr>
                        <td class="text-bold">Direccion</td>
                        <td><?php echo e($paciente->DireccionDomicilio); ?></td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

    <br>
    
    <div>
        <div class="text-bold mb-1">ANAMNESIS/ENFERMEDAD ACTUAL</div>
        <div>
            <b>Motivo de consulta:</b> <?php echo e($evolucion->Motivo); ?>

        </div>
        <div>
            <b>Tiempo de efermedad:</b> <?php echo e($evolucion->TiempoEnfermedad); ?>

        </div>
        <div>
            <b>Relato:</b> <?php echo e($evolucion->Relato); ?>

        </div>
    </div>

    <br>
    
    <table class="table">
        <tr>
            <td width="50%">
                <b>ANTECEDENTES IMPORTANTES:</b> <br>
                <?php echo e($evolucion->Antecedentes); ?>

            </td>
            <td>
                <b>RAMS:</b> <?php echo e($evolucion->Extras['Rams']?? ''); ?> <br>
                <b>TRANSFUSIONES:</b> <?php echo e($evolucion->Extras['Transfusiones']?? ''); ?>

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
        <div class="text-bold mb-1">EXAMEN FÍSICO</div>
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
    
    <div>
        <div class="text-bold mb-1">EXAMENES AUXILIARES</div>
        <ul class="list">
            <?php $__currentLoopData = $examenes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e("{$item->Item->Codigo} - {$item->Item->Nombre} x{$item->CantidadPedida} ({$item->RecetaServ->PuntoCarga->Descripcion} )"); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>

    <br>
    
    <div>
        <div class="text-bold mb-1">TRATAMIENTO</div>
        
        <div style="margin-left: 10px;">
            <div class="text-bold">Indicaciones:</div>
            <ul class="list">
                <?php $__currentLoopData = $prescripciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($item); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        
        <div style="margin-left: 10px;">
            <div class="text-bold">Medicamentos:</div>
            <ul class="list">
                <?php $__currentLoopData = $medicamentos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($item->Item->TipoProducto=='0'): ?>
                        <li><?php echo e($item->Indicacion); ?></li>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </div>

    <br>
    <!-- INTERCONSULTAS -->
    <div>
        <div class="text-bold mb-1">INTERCONSULTAS</div>
        <ul class="list">
            <?php $__currentLoopData = $interconsultas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e("{$item->EspecialidadSolicitada->Nombre} - Motivo: {$item->MotivoInterconsulta->Descripcion}"); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>

    <br>
    <!-- PROCEDIMIENTOS MÉDICOS - QUIRÚRGICOS QUE SE REALIZARÓN -->
    <div>
        <div class="text-bold mb-1">PROCEDIMIENTOS MÉDICOS - QUIRÚRGICOS QUE SE REALIZARÓN</div>
        <ul class="list">
            <?php $__currentLoopData = $procedimientos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e("{$item->Producto->Codigo} - {$item->Producto->Nombre} (DX: {$item->Diagnostico->codigo})"); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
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
    <!-- DESTINO -->
    <div>
        <span class="text-bold">DESTINO DE EGRESADO: </span> <?php echo e($atencion->DestinoAtencion->Descripcion); ?>

        <br>
        <span class="text-bold">FECHA ALTA: </span> <?php echo e($atencion->FechaEgreso? $atencion->FechaHoraEgreso->format('d/m/Y H:i') : ''); ?>

    </div>
    <br>

    <!-- RESPONSABLE -->
    <div class="text-center" style="margin-top: 80px;">
        <span>
            <span class="text-bold" style="border-top: 1px solid #000;">
                <?php echo e($evolucion->Medico->Empleado->ApellidosNombres); ?>

            </span>
            <br>
            <span>Médico Responsable</span>
        </span>
    </div>

    <!-----------------------------------------------------  EVOLUCIONES---------------------------------------------------------->

    <?php $__currentLoopData = $evoluciones->skip(1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $evo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

    <div style="page-break-after: always;"></div>
    <div class="text-center">
        <h2>EVOLUCIÓN CLÍNICA</h2>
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
                        <td><?php echo e($evo->Servicio->Nombre); ?></td>
                    </tr>
                    <tr>
                        <td class="text-bold">Fecha:</td>
                        <td><?php echo e($evo->Fecha->format('d/m/Y H:i')); ?></td>
                    </tr>
                    <tr>
                        <td class="text-bold">Cama:</td>
                        <td><?php echo e($evo->Estancia->Cama->Codigo?? '---'); ?></td>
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
        <?php
            $sv = $evo->SignoVital;
        ?>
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
            <?php $__currentLoopData = $evo->EvolucionDiagnosticos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e("{$item->Diagnostico->Codigo} - {$item->Diagnostico->Descripcion} ({$item->SubClasificacionDx->Descripcion})"); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>

    <br>
    
    <div>
        <div class="text-bold mb-1">1. ANAMNESIS</div>
        <div class="text-justify">Subjetivo: <?php echo e($evo->Subjetivo); ?></div>
    </div>

    <br>
    
    <div>
        <div class="text-bold mb-1">2. EXAMEN FÍSICO</div>
        <?php
            $ef = $evo->ExamenFisico;
        ?>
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
        <div class="text-justify"><?php echo e($evo->Apreciacion); ?></div>
    </div>

    <br>
    
    <div>
        <div class="text-bold mb-1">4. PLAN</div>
        
        <div>
            <div class="text-bold">Indicaciones:</div>
            <ul class="list">
                <?php $__currentLoopData = $evo->PrescripcionItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($item); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        
        <div>
            <div class="text-bold">Medicamentos:</div>
            <ul class="list">
                <?php $__currentLoopData = $evo->RecetasDetallesFarm; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($item->Item->TipoProducto=='0'): ?>
                        <li><?php echo e($item->Indicacion); ?></li>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        
        <div>
            <div class="text-bold">Examenes auxiliares:</div>
            <ul class="list">
                <?php $__currentLoopData = $evo->RecetasDetallesServ; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e("{$item->Item->Codigo} - {$item->Item->Nombre} x{$item->CantidadPedida} ({$item->RecetaServ->PuntoCarga->Descripcion} )"); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        
        <div>
            <div class="text-bold">Interconsultas:</div>
            <ul class="list">
                <?php $__currentLoopData = $evo->Interconsultas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e("{$item->EspecialidadSolicitada->Nombre} - Motivo: {$item->MotivoInterconsulta->Descripcion}"); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        
        <div>
            <div class="text-bold">Procedimientos:</div>
            <ul class="list">
                <?php $__currentLoopData = $evo->Procedimientos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e("{$item->Producto->Codigo} - {$item->Producto->Nombre} (DX: {$item->Diagnostico->codigo})"); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>

    </div>

    <!-- RESPONSABLE -->
    <div class="text-center" style="margin-top: 80px;">
        <span>
            <span class="text-bold" style="border-top: 1px solid #000;">
                <?php echo e($evo->Medico->Empleado->ApellidosNombres); ?>

            </span>
            <br>
            <span>Médico Responsable</span>
        </span>
    </div>

    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <!--  -------------------------------------------------PAPELETA-------------------------------------------------- -->

    <?php if($atencion->IdTipoAlta): ?>
        <div style="page-break-after: always;"></div>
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
                            <?php if($atencion->IdCamaEgreso): ?>
                                <span style="margin-left: 50px;">
                                    <b>Cama: </b><?php echo e($atencion->CamaEgreso->Codigo); ?>

                                </span>
                            <?php endif; ?>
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

    <?php endif; ?>

</body>
</html>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Emergencia\Resources/views/reports/historiaAll.blade.php ENDPATH**/ ?>