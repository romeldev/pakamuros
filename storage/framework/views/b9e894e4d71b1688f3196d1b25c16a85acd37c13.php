<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>CONTRAREFERENCIA</title>

    <link rel="stylesheet" href="<?php echo e(asset('build/css/refcon.css')); ?>">
</head>

<body>
    <?php
        $paciente = $contrareferencia->SolicitudPaciente;
        $cita = $contrareferencia->SolicitudCita;
        $responsable = $contrareferencia->ResponsableSolicitud;

        $diagnosticosOrigen = $contrareferencia->SolicitudDiagnosticos->where('Tipo', 'O');
        $diagnosticosIngreso = $contrareferencia->SolicitudDiagnosticos->where('Tipo', 'I');
        $diagnosticosEgreso = $contrareferencia->SolicitudDiagnosticos->where('Tipo', 'E');
    ?>
    <table class="table table-border">
        <tr>
            <td width="7.6%" style="border: 0; padding: 0;">
                
            </td>
            <td width="6.6%" style="border: 0; padding: 0;">
                
            </td>
            <td width="6.6%" style="border: 0; padding: 0;">
                
            </td>
            <td width="6.6%" style="border: 0; padding: 0;">
                
            </td>
            <td width="6.6%" style="border: 0; padding: 0;">
                
            </td>
            <td width="6.6%" style="border: 0; padding: 0;">
                
            </td>
            <td width="6.6%" style="border: 0; padding: 0;">
                
            </td>
            <td width="5.6%" style="border: 0; padding: 0;">
                
            </td>
            <td width="6.6%" style="border: 0; padding: 0;">
                
            </td>
            <td width="6.6%" style="border: 0; padding: 0;">
                
            </td>
            <td width="6.6%" style="border: 0; padding: 0;">
                
            </td>
            <td width="6.6%" style="border: 0; padding: 0;">
                
            </td>
            <td width="6.6%" style="border: 0; padding: 0;">
                
            </td>
            <td width="6.6%" style="border: 0; padding: 0;">
                
            </td>
            <td width="6.6%" style="border: 0; padding: 0;">
                
            </td>
        </tr>
        
        <tr>
            <td colspan="15" class="bg-gray text-bold text-center">
                1. DATOS GENERALES
            </td>
        </tr>
        
        <tr>
            <td rowspan="2" class="bg-gray text-bold text-center">FECHA</td>
            <td class="text-center">Día</td>
            <td class="text-center">Mes</td>
            <td class="text-center">Año</td>
            <td rowspan="2" class="bg-gray text-bold text-center">Hora</td>
            <td rowspan="2" class="text-center"><?php echo e($contrareferencia->FechaRegistro->format('h:i:s')); ?></td>
            <td colspan="4" rowspan="2" class="text-center"></td>
            <td colspan="3" rowspan="2" class="bg-gray text-bold text-center">N° HOJA DE REFERENCIA</td>
            <td colspan="2" rowspan="2" class="text-center"><?php echo e($contrareferencia->NroReferenciaOrigen); ?></td>
        </tr>
        <tr>
            <td class="text-center"><?php echo e($contrareferencia->FechaRegistro->format('Y')); ?></td>
            <td class="text-center"><?php echo e($contrareferencia->FechaRegistro->format('m')); ?></td>
            <td class="text-center"><?php echo e($contrareferencia->FechaRegistro->format('d')); ?></td>
        </tr>
        
        <tr>
            <td colspan="2" class="bg-gray text-bold">Código IPRESS</td>
            <td colspan="6" class="bg-gray text-bold">ESTABLECIMIENTO DE SALUD DE ORIGEN</td>
            <td colspan="2" class="bg-gray text-bold">Código IPRESS</td>
            <td colspan="5" class="bg-gray text-bold">ESTABLECIMIENTO DE SALUD DE DESTINO</td>
        </tr>
        <tr>
            <td colspan="2" class="text-center"><?php echo e($contrareferencia->IpressOrigen->CodigoSusalud); ?></td>
            <td colspan="6"><?php echo e($contrareferencia->IpressOrigen->Nombre); ?></td>
            <td colspan="2" class="text-center"><?php echo e($contrareferencia->IpressDestino->CodigoSusalud); ?></td>
            <td colspan="5"><?php echo e($contrareferencia->IpressDestino->Nombre); ?></td>
        </tr>
        
        <tr>
            <td colspan="8" class="bg-gray text-bold">SERVICIO ORIGEN DE LA CONTRAREFERENCIA (UPS)</td>
            <td colspan="7" class="bg-gray text-bold">SERVICIO DESTINO DE LA CONTRAREFERENCIA (UPS)</td>
        <tr></tr>
        <tr>
            <td colspan="8"><?php echo e($contrareferencia->UpssOrigen->Descripcion); ?></td>
            <td colspan="7"><?php echo e($contrareferencia->UpssDestino->Descripcion); ?></td>
        <tr></tr>
        
        <tr>
            <td colspan="15" class="bg-gray text-bold text-center">2. IDENTIFICACIÓN DEL PACIENTE</td>
        </tr>
        
        <tr>
            
            <td class="bg-yellow text-bold">
                <div>TIPO DOC.</div>
            </td>
            <td colspan="2" class="text-center"><?php echo e($paciente->Documento->Descripcion); ?></td>
            <td class="bg-yellow text-bold">N° DOC</td>
            <td class="text-center"><?php echo e($paciente->NroDocumento); ?></td>
            <td class="text-center">
                <label>
                    <span>RN</span>
                    <input type="checkbox" style="margin: 0 !important">
                </label>
            </td>
            <td colspan="2" class="bg-yellow text-bold">FINANCIADOR</td>
            <td colspan="2" class="text-center"><?php echo e($cita->Financiador->Descripcion); ?></td>
            <td class="bg-yellow text-bold text-center">
                <div>N°AFILIACIÓN</div>
            </td>
            <td colspan="2" class="text-center"><?php echo e($cita->NroSeguro); ?></td>
            <td class="bg-yellow text-bold text-center">
                <div style="width: 50px !important; background: none;">N° HCL</div>
            </td>
            <td class="text-center"><?php echo e($paciente->NroHistoria); ?></td>
        </tr>
        
        <tr>
            <td colspan="2" class="bg-yellow text-bold">
                <div style="width: 120px !important; background: none;">APELLIDO PATERNO</div>
            </td>
            <td colspan="2"><?php echo e($paciente->ApellidoPaterno); ?></td>
            <td colspan="2" class="bg-yellow text-bold">
                <div>APELLIDO MATERNO</div>
            </td>
            <td colspan="2"><?php echo e($paciente->ApellidoMaterno); ?></td>
            <td colspan="2" class="bg-yellow text-bold">NOMBRE(S)</td>
            <td colspan="5"><?php echo e($paciente->Nombres); ?></td>
        </tr>
        
        <tr>
            <td class="bg-yellow text-bold">SEXO</td>
            <td colspan="2" class="text-center"><?php echo e($paciente->Sexo->Descripcion); ?></td>
            <td colspan="2" class="bg-yellow text-bold">
                <div style="width: 120px !important; background: none;">FECHA NACIMIENTO</div>    
            </td>
            <td colspan="2" class="text-center"><?php echo e($paciente->FechaNacimiento->format('d/m/Y')); ?></td>
            <td class="bg-yellow text-bold">EDAD</td>
            <td colspan="7" class="text-center"><?php echo e($paciente->EdadTextDetail); ?></td>
        </tr>
        
        <tr>
            <td colspan="2" class="bg-yellow text-bold">DOMICILIO</td>
            <td colspan="5"><?php echo e($paciente->Direccion); ?></td>
            <td colspan="3" class="bg-yellow text-bold">DPTO./PROV./DIST.</td>
            <td colspan="5">
                <?php if($paciente->UbigeoActual): ?>
                    <?php echo e($paciente->DistritoActual->Provincia->Departamento->Nombre); ?> /
                    <?php echo e($paciente->DistritoActual->Provincia->Nombre); ?> /
                    <?php echo e($paciente->DistritoActual->Nombre); ?>

                <?php endif; ?>
            </td>
        </tr>
        
        <tr>
            <td colspan="15" class="bg-gray text-bold text-center">3. RESUMEN DE HISTORIA CLÍNICA</td>
        </tr>
        <tr>
            <td colspan="2" class="text-center text-bold bg-yellow">DIAGNÓSTINO DE <br> ORIGEN</td>
            <td colspan="13" style="height: 123px; vertical-align: top;">
                <?php if($diagnosticosOrigen->count()): ?>
                    <table class="table table-condensed">
                        <?php $__currentLoopData = $diagnosticosOrigen; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td style="border: none;" width="40" class="text-bold">DX <?php echo e($dx->NumeroDx); ?></td>
                                <td style="border: none;"><?php echo e($dx->Diagnostico->Descripcion); ?></td>
                                <td style="border: none;" width="100" class="text-bold">TIPO: <?php echo e($dx->TipoDx->Descripcion); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </table>
                <?php else: ?>
                    <img src="<?php echo e(imgInline('build/img/refcon-no-content2.png')); ?>" height="100%" width="100%" alt="no-dx">
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <td colspan="2" class="text-center text-bold bg-yellow">DIAGNÓSTINO DE <br> INGRESO</td>
            <td colspan="13" style="height: 123px; vertical-align: top;">
                <?php if($diagnosticosIngreso->count()): ?>
                    <table class="table table-condensed">
                        <?php $__currentLoopData = $diagnosticosIngreso; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td style="border: none;" width="40" class="text-bold">DX <?php echo e($dx->NumeroDx); ?></td>
                                <td style="border: none;"><?php echo e($dx->Diagnostico->Descripcion); ?></td>
                                <td style="border: none;" width="100" class="text-bold">TIPO: <?php echo e($dx->TipoDx->Descripcion); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </table>
                <?php else: ?>
                    <img src="<?php echo e(imgInline('build/img/refcon-no-content2.png')); ?>" height="100%" width="100%" alt="no-dx">
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <td colspan="2" class="text-center text-bold bg-yellow">DIAGNÓSTINO DE <br> EGRESO</td>
            <td colspan="13" style="height: 123px; vertical-align: top;">
                <?php if($diagnosticosEgreso->count()): ?>
                    <table class="table table-condensed">
                        <?php $__currentLoopData = $diagnosticosEgreso; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td style="border: none;" width="40" class="text-bold">DX <?php echo e($dx->NumeroDx); ?></td>
                                <td style="border: none;"><?php echo e($dx->Diagnostico->Descripcion); ?></td>
                                <td style="border: none;" width="100" class="text-bold">TIPO: <?php echo e($dx->TipoDx->Descripcion); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </table>
                <?php else: ?>
                    <img src="<?php echo e(imgInline('build/img/refcon-no-content2.png')); ?>" height="100%" width="100%" alt="no-dx">
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <td colspan="2" class="text-center text-bold bg-yellow">TRATAMIENTO <br> REALIZADO</td>
            <td colspan="13" style="height: 123px; vertical-align: top;"></td>
        </tr>
        
        <tr>
            <td colspan="15" class="bg-gray text-bold text-center">4. DATOS DE LA CONTRAREFERENCIA</td>
        </tr>
        
        <tr>
            <td colspan="3" class="bg-yellow text-bold">ORIGEN DE LA REFERENCIA</td>
            <td colspan="6"><?php echo e($contrareferencia->IpressDestino->Nombre); ?></td>
            <td colspan="3" class="bg-yellow text-bold" style="font-size: 8px;">CALIFICACIÓN DE LA REFERENCIA</td>
            <td colspan="3"><?php echo e($contrareferencia->Calificacion->Descripcion); ?></td>
        </tr>
        
        <tr>
            <td colspan="4" class="bg-yellow text-bold">SERVICIO QUE CONTRAREFIERE</td>
            <td colspan="11"><?php echo e($contrareferencia->UpssOrigen->Descripcion); ?></td>
        </tr>
        
        <tr>
            <td colspan="6" class="bg-yellow text-bold">ESPECIALIDAD QUE ORDENA LA CONTRAREFERENCIA</td>
            <td colspan="9"><?php echo e($contrareferencia->Especialidad->Descripcion); ?></td>
        </tr>
        
        <tr>
            <td colspan="15" class="bg-gray text-bold text-center">RECOMENDACIONES E INDICACIONES PARA EL SEGUIMIENTO</td>
        </tr>
        <tr>
            <td colspan="15" style="height: 100px; vertical-align: top;">
                <?php if($contrareferencia->Recomendaciones): ?>
                    <div><?php echo e($contrareferencia->Recomendaciones); ?></div>
                <?php endif; ?>
                
            </td>
        </tr>
        
        <tr>
            <td colspan="5" class="bg-gray text-bold text-center">CONDICIÓN DEL USUARIO</td>
            <td colspan="10" class="bg-gray text-bold text-center">RESPONSABLE DE LA CONTRAREFERENCIA</td>
        </tr>
        <tr>
            <td colspan="5" rowspan="6" class="text-center"><?php echo e($contrareferencia->Condicion->Descripcion); ?></td>
            <td colspan="7" class="bg-yellow text-bold">NOMBRE(S) Y APELLIDOS</td>
            <td colspan="3" rowspan="6" style="vertical-align: bottom;" class="text-center">FIRMA Y SELLO</td>
        </tr>
        <tr>
            <td colspan="7"><?php echo e("{$responsable->Nombres}, {$responsable->ApellidoPaterno} {$responsable->ApellidoMaterno}"); ?></td>
        </tr>
        <tr>
            <td colspan="7" class="bg-yellow text-bold">PROFECIÓN</td>
        </tr>
        <tr>
            <td colspan="7"><?php echo e($responsable->Profesion->Descripcion); ?></td>
        </tr>
        <tr>
            <td colspan="7" class="bg-yellow text-bold">COLEGIO PROF.</td>
        </tr>
        <tr>
            <td colspan="7"><?php echo e($responsable->Colegio->Descripcion); ?></td>
        </tr>
    </table>
</body>

</html>
<?php /**PATH D:\developer\laravel\pakamuros\Modules/Reporte\Resources/views/hoja-contrareferencia/index.blade.php ENDPATH**/ ?>