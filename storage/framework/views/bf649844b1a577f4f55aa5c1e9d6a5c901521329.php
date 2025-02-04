<?php $__env->startSection('content'); ?>

<?php
    $paciente = $atencion->paciente;
    $triaje = $atencion->triajeIngreso;
    $sv = $triaje->ingreso->signosVitales;

    $sisFiliacion = $atencion->datosAdicionales->sisFiliacion;

    $codigoAsegurado = $sisFiliacion->CodigoAsegurado;

    $blank = '<div style="height:25px; width:100px; background-color:white;"></div>';
?>

<style>

</style>

<div class="row">
    <div class="col-xs-12 text-center text-bold" style="font-size: 18px; margin-bottom: 20px">
        <span>HISTORIA CLINICA DE EMERGENCIA</span>
    </div>

    
    <div class="col-xs-6">
        <table class="table table-condensed noborder" style="margin-bottom: 0px;">
            <tr>
                <th width="180px;">Cuenta</th>
                <td><?php echo e($atencion->IdCuenta); ?></td>
            </tr>
            <tr>
                <th width="180px;">Financiamiento</th>
                <td><?php echo e($atencion->FuenteFinanciamiento->Descripcion); ?></td>
            </tr>
            <tr>
                <th>Apellidos y Nombres</th>
                <td><?php echo e($paciente->ApellidosNombres); ?></td>
            </tr>
            <tr>
                <th>Fecha Ingreso</th>
                <td><?php echo e($atencion->FechaIngreso->format('d/m/Y')); ?></td>
            </tr>
            <tr>
                <th>Hora Ingreso</th>
                <td><?php echo e($atencion->HoraIngreso); ?></td>
            </tr>
            <tr>
                <th>Consultorio Medico</th>
                <td><?php echo e($atencion->ServicioIngreso->Nombre); ?></td>
            </tr>
            <tr>
                <th>Prioridad</th>
                <td><?php echo e($atencion->Gravedad->Descripcion); ?></td>
            </tr>
            <tr>
                <th>Acompañante</th>
                <td><?php echo e($atencion->DatosAdicionales->NombreAcompaniante); ?></td>
            </tr>
            <tr>
                <th>Codigo del asegurado</th>
                <td><?php echo e($codigoAsegurado); ?></td>
            </tr>
        </table>
    </div>

    
    <div class="col-xs-6">
        <table class="table table-condensed noborder" style="margin-bottom: 0px">
            <tr>
                <th width="140px;">Nro Historia</th>
                <td><?php echo e($paciente->NroHistoriaClinica); ?></td>
            </tr>
            <tr>
                <th><?php echo e($paciente->DocIdentidad->Descripcion); ?></th>
                <td><?php echo e($paciente->NroDocumento); ?></td>
            </tr>
            <tr>
                <th>Sexo</th>
                <td><?php echo e($paciente->Sexo->Descripcion); ?></td>
            </tr>
            <tr>
                <th>Edad</th>
                <td><?php echo e($paciente->EdadText); ?></td>
            </tr>
            <tr>
                <th>F.Nacimiento</th>
                <td><?php echo e($paciente->FechaNacimiento? $paciente->FechaNacimiento->format('d/m/Y'): null); ?></td>
            </tr>

            <tr>
                <th>Telefono</th>
                <td><?php echo e($paciente->Telefono); ?></td>
            </tr>

            <tr>
                <th>Ubigeo</th>
                <td><?php echo e($paciente->UbigeoDomicilio); ?></td>
            </tr>
            <tr>
                <th>C.Poblado</th>
                <td><?php echo e($paciente->CentroPobladoDomicilio->Nombre); ?></td>
            </tr>
            <tr>
                <th>Direccion</th>
                <td><?php echo e($paciente->DireccionDomicilio); ?></td>
            </tr>

        </table>
    </div>
</div>

<div class="row page">
    
    <div class="col-sm-12" style="padding-top: 20px">
        <b>ANAMNESIS/ EMFERMEDAD ACTUAL</b>
        <table class="table table-condensed" style="margin-top: 0px">
            <tr><td><?php echo $blank; ?></td></tr>
            <tr><td><?php echo $blank; ?></td></tr>
            <tr><td><?php echo $blank; ?></td></tr>
            <tr><td><?php echo $blank; ?></td></tr>
            <tr><td></td></tr>
        </table>
    </div>

    
    <div class="col-xs-12" style="margin-top: 0x">
        <div class="row">
            <div class="col-xs-6" style="padding-top: 20px">
                <b>ANTECEDENTES IMPORTANTES</b>
            </div>

            <div class="col-xs-6">
                <b>RAMS(<span style="padding-left: 40px;"></span>)</b><br>
                <b>TRANSFUSIONES(<span style="padding-left: 40px;"></span>)</b>
            </div>

        </div>


        <table class="table table-condensed" style="margin-bottom: 0px">
            <tr><th>MEDICOS:</th></tr>
            <tr><td><?php echo $blank; ?></td></tr>
            <tr><th>QX:</th></tr>
            <tr><td><?php echo $blank; ?></td></tr>
        </table>
    </div>

    
    <div class="col-xs-12" style="margin-bottom: 20px">
        <b>SIGNOS VITALES</b>
        <table class="table table-bordered table-condensed" style="margin-bottom: 0px">
            <tr>
                <th width="14%" class="text-center">PA</th>
                <th width="14%" class="text-center">FC</th>
                <th width="14%" class="text-center">FR</th>
                <th width="14%" class="text-center">SAT.02</th>
                <th width="14%" class="text-center">TEMP</th>
                <th width="14%" class="text-center">PESO</th>
                <th width="14%" class="text-center">TALLA</th>
            </tr>
            <tr>
                <td class="text-center"><?php echo $sv->Presion?? $blank; ?></td>
                <td class="text-center"><?php echo $sv->Fc?? $blank; ?></td>
                <td class="text-center"><?php echo $sv->Fr?? $blank; ?></td>
                <td class="text-center"><?php echo $sv->Sato2?? $blank; ?></td>
                <td class="text-center"><?php echo $sv->Temp?? $blank; ?></td>
                <td class="text-center"><?php echo $sv->Peso?? $blank; ?></td>
                <td class="text-center"><?php echo $sv->Talla?? $blank; ?></td>
            </tr>
        </table>
    </div>

    
    <div class="col-xs-12" style="margin-bottom: 20px">
        <b>EXAMEN FISICO</b>
        <table class="table table-condensed" style="margin-bottom: 0px">
            <tr><td><?php echo $blank; ?></td></tr>
            <tr><td><?php echo $blank; ?></td></tr>
            <tr><td><?php echo $blank; ?></td></tr>
            <tr><td><?php echo $blank; ?></td></tr>
            <tr><td></td></tr>
        </table>
    </div>

    

    <?php
        $diagnosticosIngreso = [];
        if($atencion->IdServicioIngreso == 299 || $atencion->IdServicioIngreso == 1359) {
            $diagnosticosIngreso = $atencion->AtencionDiagnosticosIngreso;
        }

    ?>
    <div class="col-xs-12" style="margin-bottom: 20px">
        <?php
            $indexDx = 1;
        ?>
        <table class="table table-bordered table-condensed" style="margin-bottom: 0px">
            <tr>
                <th>DIAGNOSTICOS DE INGRESO</th>
                <th width="30px" class="text-center">D</th>
                <th width="30px" class="text-center">P</th>
                <th width="30px" class="text-center">R</th>
                <th width="100px" class="text-center">CIE-10</th>
            </tr>
            <?php $__currentLoopData = $diagnosticosIngreso; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $AtencionDiagnostico): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td>
                        <b style="margin-right: 10px">DX<?php echo e($indexDx); ?>:</b>
                        <?php echo e($AtencionDiagnostico->Diagnostico->Descripcion); ?>

                    </td>
                    <td class="text-center"><?php echo e($AtencionDiagnostico->subClasificacionDx->Descripcion=='Definitivo'? 'x': ''); ?></td>
                    <td class="text-center"><?php echo e($AtencionDiagnostico->subClasificacionDx->Descripcion=='Presuntivo'? 'x': ''); ?></td>
                    <td class="text-center"><?php echo e($AtencionDiagnostico->subClasificacionDx->Descripcion=='Repetitivo'? 'x': ''); ?></td>
                    <td class="text-center"><?php echo e($AtencionDiagnostico->Diagnostico->Codigo); ?></td>
                </tr>

                <?php
                    $indexDx++;
                ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php if($indexDx-1 < 4): ?>
                <?php for($i = 1; $i <= 4-($indexDx-1); $i++): ?>
                    <tr>
                        <td>
                            <b style="margin-right: 10px">DX<?php echo e($indexDx-1+$i); ?>:</b>
                        </td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                <?php endfor; ?>

            <?php endif; ?>
        </table>
        <div class="text-right">
            <i>D = (Definitivo) P = (Presuntivo) R = (Repetitivo)</i>
        </div>
    </div>
</div>

<div class="row">
    
    <div class="col-sm-12" style="margin-bottom: 20px">
        <b>EXAMEN AUXILIARES (LABORATORIO, IMAGENES)</b>
        <table class="table table-condensed" style="margin-bottom: 0px">
            <tr><td><?php echo $blank; ?></td></tr>
            <tr><td><?php echo $blank; ?></td></tr>
            <tr><td><?php echo $blank; ?></td></tr>
            <tr><td><?php echo $blank; ?></td></tr>
            <tr><td><?php echo $blank; ?></td></tr>
            <tr><td></td></tr>
        </table>
    </div>

    
    <div class="col-sm-12" style="margin-bottom: 20px">
        <b>TRATAMIENTO:</b>
        <table class="table table-condensed" style="margin-bottom: 0px">
            <tr><td><?php echo $blank; ?></td></tr>
            <tr><td><?php echo $blank; ?></td></tr>
            <tr><td><?php echo $blank; ?></td></tr>
            <tr><td><?php echo $blank; ?></td></tr>
            <tr><td><?php echo $blank; ?></td></tr>
            <tr><td><?php echo $blank; ?></td></tr>
            <tr><td></td></tr>
        </table>
    </div>

    
    <div class="col-sm-12" style="margin-bottom: 20px">
        <table class="table table-bordered table-condensed" style="margin-bottom: 0px">
            <tr>
                <th>INTERCONSULTAS SOLICITADAS/REALIZADAS</th>
                <th width="100px" class="text-center">FECHA</th>
                <th width="100px" class="text-center">HORA</th>
            </tr>

            <?php for($i = 0; $i < 3; $i++): ?>
                <tr>
                    <td><?php echo $blank; ?></td>
                    <td><?php echo $blank; ?></td>
                    <td><?php echo $blank; ?></td>
                </tr>
            <?php endfor; ?>
        </table>
    </div>

    
    <div class="col-sm-12" style="margin-bottom: 20px">
        <table class="table table-bordered table-condensed" style="margin-bottom: 0px">
            <tr>
                <th>PROCEDIMIENTOS MEDICOS - QUIRURGICOS QUE SE REALIZARON:</th>
                <th width="100px" class="text-center">CODIGO</th>
            </tr>

            <?php for($i = 1; $i <= 3; $i++): ?>
                <tr>
                    <th>P<?php echo e($i); ?>:</th>
                    <td></td>
                </tr>
            <?php endfor; ?>
        </table>
    </div>

    
    <div class="col-sm-12" style="margin-bottom: 20px">
        <table class="table table-bordered table-condensed" style="margin-bottom: 0px">
            <tr>
                <th>DIAGNOSTICOS DE EGRESO</th>
                <th width="30px" class="text-center">D</th>
                <th width="30px" class="text-center">P</th>
                <th width="30px" class="text-center">R</th>
                <th width="100px" class="text-center">CIE-10</th>
            </tr>

            <?php for($i = 1; $i <= 3; $i++): ?>
                <tr>
                    <th>DX<?php echo e($i); ?>:</th>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            <?php endfor; ?>
        </table>
        <div class="text-right">
            <i>D = (Definitivo) P = (Presuntivo) R = (Repetitivo)</i>
        </div>
    </div>

    
    <div class="col-sm-12" style="margin-bottom: 20px">
        <table class="table table table-condensed" style="margin-bottom: 0px">
            <tr>
                <th>DESTINO DE EGRESADO</th>
                <th></th>
                <th width="150px" class="text-center">Fecha de alta</th>
                <th width="100px" class="text-center">Hora</th>
            </tr>

            <tr>
                <th>( ) A su casa</th>
                <td>( ) Citado</td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <th>( ) Observacion</th>
                <td>( ) N° Cama</td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <th>( ) Hospitalizacion</th>
                <td>( ) N° Cama</td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <th>( ) Sala de Operaciones</th>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <th>( ) Contrareferencia</th>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <th>( ) Fuga</th>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <th>( ) Retiro Voluntario</th>
                <td></td>
                <td>( ) Llego Cadaver</td>
                <td></td>
            </tr>
            <tr>
                <th>( ) Morgue</th>
                <td></td>
                <td></td>
                <td></td>
            </tr>
        </table>
    </div>


    <div class="col-sm-12 text-center" style="margin-top: 80px">
        <span class="text-bold" style="border-top: 1px solid black;">
            Firma y Sello Médico Responsable Alta Médica
        </span>
    </div>
</div>
<?php $__env->stopSection(); ?>

<style>
    th, td {
        padding: 2px !important;
    }
</style>



<?php echo $__env->make('emergencia::layouts.bootstrap', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\pakamuros\Modules/Emergencia\Resources/views/reports/historia/index.blade.php ENDPATH**/ ?>