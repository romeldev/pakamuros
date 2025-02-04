<html>

<body>
    
    <?php
        $post_paciente = $solicitud->postulante;
        $examPreDon = optional($solicitud->examenPreDonacion);
    ?>

    
    <table width="100%">
        <tr>
            <td colspan="5" class="title text-center"> <strong>FORMATO DE SELECCIÓN DEL POSTULANTE </strong></td>
        </tr>
        <tr>
            <td colspan="5">PACIENTE: <?php echo e(needle($solicitud->paciente)->ApellidosNombres); ?></td>
        </tr>
        <tr>
            <td rowspan="3" width="10%">
                FECHA: <br>
                (dd/mm/aa)
            </td>
            <td rowspan="3" width="15%" class="border-box text-center">
                <strong><?php echo e(dateFormat($solicitud->fechaSolicitud, 'd/m/Y')); ?></strong>
            </td>
            <td width="30%" class="pl-2">
                N° POSTULANTE:
            </td>
            <td>
                <?php echo e(str_pad($solicitud->codigoPostulante, 7, '0', STR_PAD_LEFT)); ?>

            </td>
            <td>
                HEMATOCRITO: <?php echo e($examPreDon->hematocrito); ?>

            </td>
        </tr>
        <tr>
            <td width="30%" class="pl-2">
                CÓDIGO DONANTE:
            </td>
            <td>
                <strong style="font-size: 15"><?php echo e(str_pad($solicitud->codigoDonante, 7, '0', STR_PAD_LEFT)); ?></strong>
            </td>
            <td>
                HEMOGLOBINA: <?php echo e($examPreDon->hemoglobina); ?>

            </td>
        </tr>
        <tr>
            <td width="30%" class="pl-2">
                <?php echo e(optional($post_paciente->TipoDocIdentidad)->Descripcion); ?>:
            </td>
            <td>
                <?php echo e($post_paciente->NroDocumento); ?>

            </td>
            <td>
                G.S Y R.H FENOTIPO:
                <?php echo e(implode(' ', [$examPreDon->grupo_sanguineo, $examPreDon->factor_rh, optional(optional($examPreDon)->fenotipo)->nombre])); ?>

            </td>
        </tr>
        <tr>
            <td class="pt-2" width="10%">
                TIPO DONANTE:
            </td>
            <td class="pt-2" colspan="2">
                <strong><?php echo e(strtoupper($solicitud->tipoDonante->nombre)); ?></strong>
            </td>
            <td class="pt-2">
                TOMO PRUEBA:
            </td>
            <td class="pt-2">
                <?php echo e(optional(optional($examPreDon)->tomoPrueba)->FullName); ?>

            </td>
        </tr>
    </table>

    
    <?php
        $distrito = $post_paciente->DistritoDomicilio;
        $provincia = $distrito ? $distrito->provincia : null;
        $departamento = $provincia ? $provincia->departamento : null;
    ?>
    <table width="100%">
        <tr>
            <td colspan="6" class="border-top"><strong>1. DATOS PERSONALES</strong></td>
        </tr>
        <tr>
            <td>APELLIDOS: </td>
            <td colspan="5"><?php echo e($post_paciente->ApellidoPaterno . ' ' . $post_paciente->ApellidoMaterno); ?></td>
        </tr>
        <tr>
            <td>NOMBRES: </td>
            <td colspan="2"><?php echo e($post_paciente->Nombres); ?></td>
            <td>SEXO: </td>
            <td colspan="2"><?php echo e($post_paciente->tipoSexo->Descripcion); ?></td>
        </tr>
        <tr>
            <td>EDAD:</td>
            <td colspan="2"><?php echo e($solicitud->edad_postulante_anos); ?> AÑOS</td>
            <td>ESTADO CIVIL: </td>
            <td colspan="2"><?php echo e(needle($post_paciente->TipoEstadoCivil)->Descripcion); ?></td>
        </tr>
        <tr>
            <td>LUGAR NACIMIENTO: </td>
            <td colspan="2"><?php echo e(needle($post_paciente->DistritoNacimiento)->Nombre); ?></td>
            <td>PROCEDENCIA: </td>
            <td colspan="2"><?php echo e(needle($post_paciente->DistritoProcedencia)->Nombre); ?></td>
        </tr>
        <tr>
            <td>DIRECCIÓN DOMICILIO: </td>
            <td colspan="5"><?php echo e($post_paciente->DireccionDomicilio); ?></td>
        </tr>
        <tr>
            <td width="15%">
                DISTRITO:
            </td>
            <td>
                <?php echo e(needle($distrito)->Nombre); ?>

            </td>
            <td width="15%">
                PROVINCIA:
            </td>
            <td>
                <?php echo e(needle($provincia)->Nombre); ?>

            </td>
            <td width="15%">
                DEPARTAMENTO:
            </td>
            <td>
                <?php echo e(needle($departamento)->Nombre); ?>

            </td>
        </tr>
        <tr>
            <td width="15%">
                OCUPACIÓN:
            </td>
            <td>
                <?php echo e(needle($post_paciente->TipoOcupacion)->descripcion); ?>

            </td>
            <td width="15%">
                TELÉFONO:
            </td>
            <td>
                <?php echo e($post_paciente->Telefono); ?>

            </td>
            <td width="15%">
                CELULAR:
            </td>
            <td>

            </td>
        </tr>
        <tr>
            <td width="15%">
                E-MAIL:
            </td>
            <td>
                <?php echo e($post_paciente->Email); ?>

            </td>
            <td width="15%">
                LUGAR TRABAJO:
            </td>
            <td colspan="3">
            </td>
        </tr>
        <?php $__currentLoopData = needle($solicitud->postulante)->viajes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $viaje): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td width="15%">
                    VIAJE:
                </td>
                <td>
                    <?php echo e($viaje->lugar); ?>

                </td>
                <td width="15%">
                    PERMANENCIA:
                </td>
                <td>
                    <?php echo e($viaje->valorPermanencia . ' ' . $viaje->permanencia->nombre); ?>

                </td>
                <td width="15%">
                    FECHA:
                </td>
                <td>
                    <?php echo e(dateFormat($viaje->fechaViaje, 'd/m/Y')); ?>

                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </table>

    
    <?php
        $examenFisico = $solicitud->examenFisico;
    ?>
    <?php if($examenFisico): ?>
        <table width="100%">
            <tr>
                <td colspan="8" class="border-top">
                    <strong>2. EXAMEN FISICO</strong>
                </td>
            </tr>
            <tr>
                <td width="15%">PESO:</td>
                <td><?php echo e($examenFisico->peso); ?> Kg.</td>
                <td>TALLA:</td>
                <td><?php echo e($examenFisico->talla); ?> mt.</td>
                <td>PRESIÓN ARTERIAL:</td>
                <td><?php echo e($examenFisico->presion_sistolica); ?> / <?php echo e($examenFisico->presion_diastolica); ?> mmHg</td>
            </tr>
            <tr>
                <td width="15%">FREC. CARD. :</td>
                <td><?php echo e($examenFisico->frec_cardiaca); ?></td>
                <td>TEMPERATURA:</td>
                <td><?php echo e($examenFisico->temperatura); ?> °C</td>
                <td>INSPECCION BRAZOS (ACCESO VENOSO)</td>
                <td colspan="3"><?php echo e($examenFisico->accesoVenoso->nombre ?? null); ?></td>
            </tr>
            <tr>
                <td width="15%">Observaciones:</td>
                <td colspan="7"><?php echo e($examenFisico->observacion); ?></td>
            </tr>
            <?php if($examenFisico->EstadoexamenfisicoId == 3): ?>
                <tr>
                    <td colspan="8" class="border-top">EN CASO EL POSTULANTE NO CALIFIQUE HASTA ESTE PUNTO, SE DA POR
                        FINALIZADO EL PROCESO DE
                        SELECCIÓN. FIRMANDO EL POSTULANTE EN SEÑAL DE ACEPTACIÓN: (PRE-EXTRACCIÓN)</td>
                </tr>
                <tr>
                    <td colspan="8" class="height-45"></td>
                </tr>
                <tr>
                    <td colspan="3" class="border-top dotted text-center">FIRMA DEL ENTREVISTADOR</td>
                    <td></td>
                    <td colspan="4" class="border-top dotted text-center">FIRMA DEL POSTULANTE</td>
                </tr>
                <tr>
                    <td colspan="3" class="text-center"><?php echo e($examenFisico->especialistaEvalua->FullName ?? null); ?>

                    </td>
                    <td></td>
                    <td colspan="4" class="text-center"><?php echo e($post_paciente->FullName); ?></td>
                </tr>
            <?php endif; ?>
        </table>
    <?php endif; ?>
    
    <?php
        $request = new \Illuminate\Http\Request();
        $respuestasExaminador = Modules\BancoSangre\Http\Resources\Seleccion\RespuestaEncuestaResource::collection(
            $solicitud->respuestasExaminador,
        )->toArray($request);
    ?>
    <?php echo $__env->renderWhen(count($respuestasExaminador) > 0, 'bancosangre::pdf.donacion.layouts.cuetionario', [
        'respuestas' => $respuestasExaminador,
    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path'])); ?>
    
    <?php
        $request = new \Illuminate\Http\Request();
        $respuestasEntrevistador = Modules\BancoSangre\Http\Resources\Seleccion\RespuestaEncuestaResource::collection(
            $solicitud->respuestasEntrevistador,
        )->toArray($request);
    ?>
    <?php echo $__env->renderWhen(count($respuestasEntrevistador) > 0, 'bancosangre::pdf.donacion.layouts.cuetionario', [
        'respuestas' => $respuestasEntrevistador,
    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path'])); ?>

    
    <?php if($solicitud->precalificacionDetalle): ?>
        <table width="100%" class="tbl-breaker">
            <tr>
                <td colspan="4" class="border-top">
                    <strong>PRE-CALIFICACIÓN</strong>
                </td>
            </tr>
            <tr>
                <td class="text-center" colspan="4">
                    <strong><?php echo e($solicitud->precalificacion->nombre); ?></strong>
                </td>
            </tr>
            <?php if($solicitud->precalificacion_id == 3): ?>
                <tr>
                    <td width="15%">
                        TIEMPO:
                    </td>
                    <td>
                        <?php echo e($solicitud->precalificacionDetalle->permanencia->nombre); ?>

                        <?php echo e($solicitud->precalificacionDetalle->tiempo); ?>

                    </td>

                    <td width="15%">
                        FECHA QUE PUEDE RETOMAR:
                    </td>
                    <td>
                        <?php echo e($solicitud->precalificacionDetalle->fecha_habilitacion); ?>

                    </td>
                </tr>
            <?php endif; ?>
            </tr>
            <?php if($solicitud->precalificacion_id != 2): ?>
                <tr>
                    <td width="15%">
                        MOTIVO:
                    </td>
                    <td colspan="3">
                        <?php echo e($solicitud->precalificacionDetalle->motivo); ?>

                    </td>
                </tr>
            <?php endif; ?>
            <?php if(in_array($solicitud->precalificacion_id, [3, 4])): ?>
                <tr>
                    <td colspan="4">EN CASO SE DETERMINE QUE EL POSTULANTE NO CALIFIQUE, SE DA POR FINALIZADO EL
                        PROCESO. FIRMANDO
                        EN SEÑAL DE ACEPTACIÓN</td>
                </tr>

                <tr>
                    <td colspan="4" class="height-45"></td>
                </tr>
                <tr>
                    <td colspan="4" class="height-45"></td>
                </tr>
                <tr>
                    <td class="border-top dotted text-center" colspan="2">FIRMA Y SELLO DEL ENTREVISTADOR</td>
                    <td></td>
                    <td class="border-top dotted text-center">FIRMA DEL POSTULANTE</td>
                </tr>
                <tr>
                    <td class="text-center" colspan="2"><?php echo e(optional($solicitud->especialistaValida)->FullName); ?>

                    </td>
                    <td></td>
                    <td class="text-center"><?php echo e($post_paciente->FullName); ?></td>
                </tr>
                <tr>
                    <td class="text-center" colspan="2"></td>
                    <td></td>
                    <td class="text-center"><strong>(PRE-EXTRACCIÓN)</strong></td>
                </tr>
            <?php endif; ?>
            <tr>
                <td> <strong>OBSERVACIONES:</strong></td>
                <td colspan="3"> </td>
            </tr>
        </table>
    <?php endif; ?>
    <?php if($solicitud->precalificacion_id == 2): ?>
        <table width="100%" class="tbl-unbreaker">

            <tr>
                <td colspan="5" class="border-top">
                    <strong>CONSENTIMIENTO INFORMADO DEL POSTULANTE (EG05-FR09):</strong>
                </td>
            </tr>
            <tr>
                <td colspan="5">
                    Yo, voluntariamente dono mi sangre y derivados a esta institución. Concedo autorización para que se
                    obtenga la cantidad apropiada de sangre y sea examinada y utilizada en la transfusion sanguínea.He
                    tenido la oportunidad de preguntar sobre este procedimiento, y entiendo lo que es y cuales son sus
                    riesgos y tambien he tenido oportunidad de rechazar que lo realicen. He revisado y entendido la
                    informacion que me dieron referente a la propagación del virus del SIDA a traves de donaciones de
                    sangre, plaquetas o plasma, por lo tanto, yo considero que mi sangre debe ser examinada para los
                    anticuerpos del SIDA y otras enfermedades infeccionas. EN mi consentimiento yo certifico que he
                    contestado con toda veracidad las preguntas que se me realizaron. Yo por medio de la presente eximo
                    de toda responsabilidad a esta institución y a sus miembros de cualquier reclamo o demanda que yo,
                    mis herederos, ejecutores o administradores tengan o puedan tener en contra de cualquier de ellos en
                    lo que se refiere a esta donación y cualquier consecuencia como resultado directo o indirecto de
                    ella.
                </td>
            </tr>

            <tr>
                <td colspan="4" class="height-45"></td>
                <td rowspan="3" class="text-right border-box">
                </td>
            </tr>
            <tr>
                <td colspan="4" class="height-45"></td>
            </tr>
            <tr>
                <td class="border-top dotted text-center" colspan="2">FIRMA Y SELLO DEL ENTREVISTADOR</td>
                <td></td>
                <td class="border-top dotted text-center">FIRMA DEL POSTULANTE</td>
            </tr>
            <tr>
                <td class="text-center" colspan="2"><?php echo e(optional($solicitud->especialistaEntrevista)->FullName); ?>

                </td>
                <td></td>
                <td class="text-center"><?php echo e($post_paciente->FullName); ?></td>
                <td width="10%" class="text-center">HUELLA</td>
            </tr>
        </table>
    <?php endif; ?>
    
    <?php if($solicitud->diferido): ?>
        <strong style="font-size: 10rem;color:red; padding-left: 3rem;">DIFERIDO</strong>
    <?php endif; ?>
</body>

</html>

<style>
    td {
        font-size: 9px;
        /*padding-left: 0.5rem !important;*/
    }
</style>
<?php /**PATH C:\laragon\www\pakamuros\Modules/BancoSangre\Resources/views/pdf/donacion/seleccion_donante.blade.php ENDPATH**/ ?>