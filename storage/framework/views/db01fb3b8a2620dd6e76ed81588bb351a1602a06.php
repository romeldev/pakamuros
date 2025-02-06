<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Consentimiento</title>

    <?php echo cssInLine('css/oficio.css'); ?>

    <style>
        .text-size {
            font-size: 11px;
        }
        .signature-table {
            width: 100%;
            text-align: center;
            margin: 0 auto;
            border-collapse: collapse;
        }
        .signature-cell {
            padding: 20px; /* Espaciado interno */
        }
    </style>

</head>
<body>
    
    <div class="text-center">
        <h3><?php echo e($title); ?></h3>
    </div>
    <div class="text-justify text-size">
        Señor (a) <?php echo e($consentimiento->Paciente->ApellidosNombres); ?> Buenos días (tardes-noches); usted viene a este Establecimiento de Salud para recibir atenciones sanitarias, las mismas que serán brindadas por un
        profecional médico y/o de las ciencias de la salud que a la vez es docente; este profesional se encuentra acompañado de sus alumnos,
        quienes deberán aprender sobre la enfermedad que usted tiene; sólo observarán, tal vez podrán entrevistarlo (a) o participar en algún
        procedimiento médico que realice el profesional docente; siempre y cuando usted autorice que ellos estén presentes o conversar co usted
        o participar en el procedimiento que le realice el profesional de la salud tratante.
        <br><br>
        Estas actividades docenetes se realizarán respetando sus derechos establecidos en la Ley N° 29414, Ley que establece los derechos de
        las personas usuarias de los servicios de salud, y su reglamento, aprobado por Decreto Supremo N° 027-2015-SA; sobre el cual aclararemos
        toda duda o inquietud que usted puedad tener al respecto. Tenga la plena seguridad que al amparo de la Ley N° 29733, Ley de Prtección de Datos
        Personales y su Reglamento aprobado medicante Decreto Supremo N°003-2013-JUS; reguardaremos en todo el momento su intimidad,
        confidencialidad de sus datos personales, información sobre sus enfermedad, creencias, orientación sexual, religión, hábitos o costumbres
        culturales, en cumplimiento de las Leyes y Reglamentos en mención.
        <br><br>
        Considerando que el reglamento de la Ley N° 29414, señala que toda persona tiene derecho a otorgar o negar su consentimiento de forma
        libre y voluntaria, para la exploración, tratamiento o exhibición de imágenes con fines docentes, luego de la información brindada, le
        solicitamos su CONSENTIMIENTO si así usted lo considera, para que los estudiantes de las cincias de las salud participen en su atención. Su
        autorización contribuye a que en un futuro cercano, ya profesionales, ellos también puedan atender adecuadamente a otras personas.
        <br> 
    </div>
    <div class="text-center">
        <h3>EXPRESIÓN DEL CONSENTIMIENTO INFORMADO</h3>
    </div>
    <div class="text-justify text-size">
        Fecha: <?php echo e($consentimiento->Fecha->format('d/m/Y')); ?> <?php echo e($consentimiento->Hora); ?>

        <br>
        Yo, <?php echo e($consentimiento->Paciente->ApellidosNombres); ?> Con <?php echo e($consentimiento->TipoDocumento->Descripcion); ?> N° <?php echo e($consentimiento->NroDoc); ?> e Historia Clínica N° <?php echo e($consentimiento->Paciente->NroDocumento); ?>

        <br><br>
        Declaro haber sido informado (a) de las actividades de docencia que se realizarán durante mi atención en el establecimiento de salud y
        resueltas todas mis inquietudes y preguntas al respecto, consiente de mis derechos y en forma voluntaria, en cumplimiento del artículo N°
        119 del Decreto Supremo 013-2006-SA; Si( <?php echo e($consentimiento->Autorizado ? 'X' : ''); ?> ) No ( <?php echo e($consentimiento->Autorizado ? '' : 'X'); ?> ) doy mi consentimiento para que dos estudiantes (02) de las ciencias de la salud
        participen durante mi atención, bajo la supervisión y observación del profesional de salud docente. Si se requiere la grabación de un vídeo o
        audio o toma fotográfica u otro medio de registro y únicamente como parte de material de enseñanza o docencia, no seré identificado (a);
        <br><br>
        Si consiento que sea grabado: Video( <?php echo e($consentimiento->Video ? 'X' : ''); ?> )      Audio( <?php echo e($consentimiento->Audio ? 'X' : ''); ?> )    Toma fotografía ( <?php echo e($consentimiento->Foto ? 'X' : ''); ?> )
        <br>
        No consiento que sea grabado: Video( <?php echo e($consentimiento->Video ? '' : 'X'); ?> )      Audio( <?php echo e($consentimiento->Audio ? '' : 'X'); ?> )    Toma fotografía ( <?php echo e($consentimiento->Foto ? '' : 'X'); ?> )

    </div>

    <table class="signature-table text-size" style="margin-top: 100px">
        <tr>
            <td class="signature-cell">
                ----------------------------------------------------<br>
                Firma o huella digital del paciente o <br>
                representante legal<br>
                <?php echo e($consentimiento->TipoDocumentoRepresentante->Descripcion); ?>: <?php echo e($consentimiento->NroDocRepresentante); ?>

            </td>
            <td class="signature-cell">
                -----------------------------------------------------<br>
                Firma y sello del profesional de la salud docente <br>
                que informa y toma el consentimiento<br>
                <?php echo e($consentimiento->UsuarioRegistra->TipoDocumento->Descripcion); ?>: <?php echo e($consentimiento->UsuarioRegistra->NroDocumento); ?> 
            </td>
        </tr>
    </table>
    <!-- REVOCATORIA -->
    <?php if($consentimiento->FechaRev): ?>
        <div class="text-center">
            <h3>REVOCATORIA/DESAUTORIZACIÓN DEL CONSENTIMIENTO</h3>
        </div>
        <div class="text-size">
            Fecha: <?php echo e($consentimiento->FechaRev->format('d/m/Y')); ?> <?php echo e($consentimiento->HoraRev); ?>

        </div>
        <table class="signature-table text-size" style="margin-top: 100px">
            <tr>
                <td class="signature-cell">
                    ----------------------------------------------------<br>
                    Firma o huella digital del paciente o <br>
                    representante legal<br>
                    <?php echo e($consentimiento->TipoDocumentoRepresentanteRev->Descripcion); ?>: <?php echo e($consentimiento->NroDocRepresentanteRev); ?>

                </td>
                <td class="signature-cell">
                    -----------------------------------------------------<br>
                    Firma y sello del profesional de la salud docente <br>
                    que informa y toma el consentimiento<br>
                    <?php echo e($consentimiento->UsuarioRevoca->TipoDocumento->Descripcion); ?>: <?php echo e($consentimiento->UsuarioRevoca->NroDocumento); ?> 
                </td>
            </tr>
        </table>  
    <?php endif; ?>
           

    
</body>
</html>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Docencia\Resources/views/formatos/consentimiento.blade.php ENDPATH**/ ?>