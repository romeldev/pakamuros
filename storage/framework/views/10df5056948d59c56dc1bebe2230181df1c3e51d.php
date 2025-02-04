<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <h1 class="header">NOTAS DE ENFERMERÍA</h1>
    <style scoped>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th,
        td {
            border: 1px solid black;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
        }
        .header {
            text-align: center;
            font-weight: bold;
        }
        .items-title {
            font-weight: bold;
        }
        .items-foter {
            width: 10%;
            /* Establece un ancho menor para Fecha y Hora */
            text-align: center;
        }
        .long-cell {
            width: 20%;
            height: 200px;
            /* Ajusta el ancho al deseado */
            text-align: left;
            /* Si prefieres alinear el texto a la izquierda */
        }
        body {
            font-family: 'Verdana', sans-serif;
            margin: 0;
            padding: 0;
        }
        .datos-generales {
            font-family: 'Verdana', sans-serif;
            margin-bottom: 20px;
            font-size: 16px;
            /* Reduce font size */
        }
        th.datos-generales,
      
        .datos-generales td {
            font-weight: normal;
        }

        .datos-generales .row {
            display: block;
        }
        .datos-generales .row>div {
            display: inline-block;
            margin-right: 20px;
            /* Espacio entre elementos */
            vertical-align: top;
        }
        .datos-generales strong {
            font-weight: bold;
        }
        .datos-generales div {
            margin-bottom: 5px;
        }
        .container {
            position: absolute;
            width: 100%;
        }
        .content {
            padding-bottom: 100px;
            /* Asegura que haya espacio para el footer */
        }
        .datos-generales {
            margin: 0;
            padding: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th,
        td {
            border: 1px solid black;
            padding: 8px;
        }
        body {
            display: flex;
            flex-direction: column;
            height: 100vh;
            margin: 0;
        }
        .container {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .content {
            flex: 1;
        }
        .footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            text-align: right;
        }
        .datos-generales {
            margin: 0;
            padding: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }
        th,
        td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
  
        .items-desc {
            /* font-family: 'Verdana', sans-serif; */
            margin-bottom: 20px;
            font-size: 16px;
            text-align: left;

            /* Reduce font size */
        }
        th.items-desc {
            /* font-family: 'Verdana', sans-serif; */
            text-transform: uppercase;
            
            /* margin-bottom: 20px; */
            padding: 3px;
            font-size: 13px;
            background-color: #ffffff;
            /* Reduce font size */
        }
        td.items-desc {
            /* font-family: 'Verdana', sans-serif; */
            font-family:'Verdana', sans-serif;
            /* text-transform: uppercase; */
            border: 1px solid rgb(90, 88, 88);
            background-color: #ffffff;
            
            /* margin-bottom: 20px; ancho del renglon*/
            padding: 3px;
            font-size: 14px;
            /* Reduce font size */
        }
        .hora {
            width: 5%;
            /* Reducir el ancho a 5% para la hora */
            text-align: center;
        }
        td.hora {
            /* text-transform: uppercase; */
            font-family:'Verdana', sans-serif;
            padding: 3px;
            border: 1px solid rgb(90, 88, 88);
            font-size: 14px;
        }
        th.hora {
            text-transform: uppercase;
            padding: 3px;
            border: 1px solid rgb(90, 88, 88);
            font-size: 14px;
            background-color: #c1bcbc;
        }
        /* Mantén el ancho de la columna de fecha */
        .fecha {
            width: 15%;
            font-family: 'Verdana', sans-serif;
            /* Mantén un ancho más generoso para la fecha */
            text-align: center;

        }
        td.fecha {
            /* text-transform: uppercase; */
            font-family:'Verdana', sans-serif;
            padding: 3px;
            font-size: 14px;
        }
        th.fecha {
            text-transform: uppercase;
            padding: 3px;
            font-size: 14px;
            background-color: #c1bcbc;
        }
        .items-nota {            
            font-family: 'Verdana', sans-serif;
            margin-bottom: 20px;
            font-size: 16px;
            /* Reduce font size */
        }
        th.items-nota {
            text-transform: uppercase;
            /* font-weight: bold; */
            padding: 5px;
            /* border: 1px solid rgb(90, 88, 88); */
            font-size: 12px;
            /* Reduce font size */
            background-color: #c1bcbc;
        }
        .items-nota {
            width: 80%;
            text-align: left;
        };

    </style>
</head>
<?php echo $watermark ?? ''; ?>


<?php
    use Carbon\Carbon;
    $fechaApertura = new Carbon($notaenfermeria->FechaApertura);
    $fechaNacimiento = new Carbon($atencion->paciente->FechaNacimiento);
    $edad = $fechaNacimiento->diffInYears($fechaApertura);

    [$fechaApertura, $horaApertura] = explode(' ', $notaenfermeria->FechaApertura);
    // [$fechaCierre, $horaCierre] = explode(' ', $notaenfermeria->FechaCierre);
    $horaApertura = substr($horaApertura, 0, 5);
    // $horaCierre = substr($horaCierre, 0, 5);
?>
<body>
    <div class="datos-generales">
        <strong> DATOS GENERALES</strong>
        <br><br>
        <div class="row">
            <div><strong>PACIENTE:</strong> <?php echo e(strtoupper($atencion->paciente->ApellidosNombres)); ?></div>
            <div><strong>EDAD:</strong> <?php echo e(strtoupper($edad)); ?></div>
            <div><strong>SEXO:</strong> <?php echo e(strtoupper($sexopaciente->sexo->Descripcion)); ?></div>
            <div><strong>N° H.C:</strong> <?php echo e(strtoupper($atencion->paciente->NroDocumento)); ?></div>
            <div><strong>N° ARCHIVO:</strong> <?php echo e(strtoupper($atencion->paciente->NroHistoriaClinica)); ?></div>
        </div>
    </div>
</body>

<br>
<table>
    <tr>
        <th class="fecha" style="text-transform: uppercase;">Fecha</th>
        <th class="hora"style="text-transform: uppercase;">Hora</th>
        <th class="items-nota" colspan="4" style="text-transform: uppercase;"></th>
        
    </tr>
    <tr>
        <th class="items-desc" style="text-transform: uppercase;"></th>
        <th class="items-desc"style="text-transform: uppercase;"></th>
        <th class="items-desc" colspan="4" style="text-transform: uppercase;">S (Datos Subjetivos)</th>
        
    </tr>
    <tr>
        
        <td class="fecha"><?php echo e($fechaApertura); ?></td>
        <td class="hora"><?php echo e($horaApertura); ?></td>
        <td class="items-desc" colspan="4"><?php echo e($notaenfermeria->DatosSubjetivos); ?></td>
    </tr>
    <tr>
        <th class="items-desc" style="text-transform: uppercase;"></th>
        <th class="items-desc" style="text-transform: uppercase;"></th>
        <th class="items-desc" colspan="4" style="text-transform: uppercase;">O (Datos Objetivos)</th>
    </tr>
    <tr>
        <td class="fecha"><?php echo e($fechaApertura); ?></td>
        <td class="hora"><?php echo e($horaApertura); ?></td>
        <td class="items-desc" colspan="4"><?php echo e($notaenfermeria->DatosObjetivos); ?></td>
    </tr>
    <tr>
        <th class="items-desc" style="text-transform: uppercase;"></th>
        <th class="items-desc" style="text-transform: uppercase;"></th>
        <th class="items-desc" colspan="4" style="text-transform: uppercase;">A (Análisis - Diagnósticos de
            Enfermería)</th>
    </tr>

    <?php $__currentLoopData = $notaenfermeria->notasDiagnosticos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            [$fechaRegistro, $horaRegistro] = explode(' ', $item->FechaRegistro);
        ?>

        <tr>
            <td class="fecha">-</td>
            <td class="hora">-</td>
            <td class="items-desc" colspan="4"><?php echo e($loop->iteration); ?>.- <?php echo e($item->Descripcion); ?></td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <tr>
        <th class="items-desc" style="text-transform: uppercase;"></th>
        <th class="items-desc" style="text-transform: uppercase;"></th>
        <th class="items-desc" colspan="4" style="text-transform: uppercase;">P (Plan de Cuidados)</th>
    </tr>
    <?php $__currentLoopData = $notaenfermeria->notasPlanes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            [$fechaRegistro, $horaRegistro] = explode(' ', $item->FechaRegistro);
        ?>

        <tr>
            <td class="fecha">-</td>
            <td class="hora">-</td>
            <td class="items-desc" colspan="4"><?php echo e($loop->iteration); ?>.- <?php echo e($item->Descripcion); ?></td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <?php
        // Ordenar las intervenciones por FechaRegistro y HoraRegistro
        $intervencionesOrdenadas = $notaenfermeria->notasIntervencion->sortBy(function($item) {
            return strtotime($item->FechaRegistro);
        });
    ?>
    <tr>
        <th class="items-desc" style="text-transform: uppercase;"></th>
        <th class="items-desc" style="text-transform: uppercase;"></th>
        <th class="items-desc"colspan="4" style="text-transform: uppercase;">I (Intervenciones)</th>
    </tr>
    
    <?php $__currentLoopData = $intervencionesOrdenadas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            [$fechaRegistro, $horaRegistro] = explode(' ', $item->FechaRegistro);
            $horaRegistro = substr($horaRegistro, 0, 5);
        ?>

        <tr>
            <td class="fecha"><?php echo e($fechaRegistro); ?></td>
            <td class="hora"><?php echo e($horaRegistro); ?></td>
            <td class="items-desc" colspan="4"><?php echo e($loop->iteration); ?>.- <?php echo e($item->Descripcion); ?></td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <?php
        // Ordenar las intervenciones por FechaRegistro y HoraRegistro
        $intervencionesOrdenadas = $notaenfermeria->notasEvaluacion->sortBy(function($item) {
            return strtotime($item->FechaRegistro);
        });
    ?>
    <tr>
        <th class="items-desc"style="text-transform: uppercase;"></th>
        <th class="items-desc" style="text-transform: uppercase;"></th>
        <th class="items-desc" colspan="4" style="text-transform: uppercase;">E (Evaluación de las intervenciones
            ejecutadas)</th>
    </tr>
    
    <?php $__currentLoopData = $intervencionesOrdenadas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

        <?php
            [$fechaRegistro, $horaRegistro] = explode(' ', $item->FechaRegistro);
            $horaRegistro = substr($horaRegistro, 0, 5);
        ?>
        <tr>
            <td class="fecha"><?php echo e($fechaRegistro); ?></td>
            <td class="hora"><?php echo e($horaRegistro); ?></td>
            <td class="items-desc" colspan="4"><?php echo e($loop->iteration); ?>.- <?php echo e($item->Descripcion); ?></td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

</table>

</body>

</html>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Enfermeria\Resources/views/reports/solicitudInsumo/vistaPrevia.blade.php ENDPATH**/ ?>