<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type"
        content="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
</head>
<link href="<?php echo e(mix('css/style_pdf_print.css')); ?>" rel="stylesheet">
<?php
    $codigo = $filtros['codigo'];
    $farm = \App\SIGH\Models\Common\FarmAlmacen::find($filtros['almacenId']);
    $records = collect($resources['records']);
    $grouped = $records->groupBy(['Almacen', 'Insumo']);
    $grouped = $grouped->mapWithKeys(function ($group, $key) {
        $grouped = $group->sortKeys();
        return [$key => $grouped];
    });
    $grouped = $grouped->sortKeys();
?>
<table width="100%">
    <tr>
        <td class="text-center">
            <strong><span class="font-size-10">SALDO DE FARMACIA POR LOTES CALCULADOS</span></strong> <br>
            <?php if($farm): ?>
                <span class="font-size-12"><?php echo e(capitalize($farm->descripcion)); ?></span> <br>
            <?php endif; ?>
            <?php if(isset($filtros['codigo'])): ?>
                <?php
                    $codigos = explode(',', $filtros['codigo']);
                    $prods = \App\SIGH\Models\Facturacion\CatalogoBienInsumo::whereIn('Codigo', $codigos)->get();
                    $prods_text = $prods
                        ->map(function ($item) {
                            return '(' . $item->Codigo . ') ' . $item->Nombre;
                        })
                        ->implode(', ');
                ?>
                <span class="font-size-12">Producto: <?php echo e(capitalize($prods_text)); ?> </span>
            <?php endif; ?>
            <br>
        </td>
    </tr>
</table>
<?php $__currentLoopData = $grouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keyA => $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="almacen-class text-center">
        <strong><?php echo e($keyA); ?></strong>
    </div><br>
    <?php $__currentLoopData = $group; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keyI => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <hr>
        </hr>
        <?php
            $ingreso = 0;
            $salida = 0;
        ?>
        <table width="100%" class="tbl-unbreaker">
            <thead>
                <tr>
                    <th colspan="7" class="text-left" width="100%">
                        <strong><?php echo e('(' . trim($items[0]['Codigo']) . ') ' . "$keyI"); ?></strong>
                    </th>
                </tr>
                <tr>
                    
                    <th width="35%">Insumo</th>
                    <th width="10%">Lote</th>
                    <th width="10%">TipoSalida</th>
                    <th width="15%">FechaVencimiento</th>
                    <th width="10%">Ingreso</th>
                    <th width="10%">Egreso</th>
                    <th width="10%">Saldo</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $ingreso += $row['Ingreso'];
                        $salida += $row['Egreso'];
                        $class = $row['Saldo'] < 0 ? 'error-row red--text' : 'black--text';
                    ?>
                    <tr class="<?php echo e($class); ?>">
                        
                        <td><?php echo e($row['Insumo']); ?></td>
                        <td><?php echo e($row['Lote']); ?></td>
                        <td><?php echo e($row['TipoSalida']); ?></td>
                        <td><?php echo e($row['FechaVencimiento']); ?></td>
                        <td><?php echo e($row['Ingreso']); ?></td>
                        <td><?php echo e($row['Egreso']); ?></td>
                        <td><?php echo e($row['Saldo']); ?></td>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <th colspan="4">
                    </th>
                    <th style="font-weight: bold;">
                        <?php echo e($ingreso); ?>

                    </th>
                    <th style="font-weight: bold;">
                        <?php echo e($salida); ?>

                    </th>
                    <th style="font-weight: bold;">
                        <?php echo e($ingreso - $salida); ?>

                    </th>
                </tr>
                
            </tbody>
        </table>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<style>
    table th {
        border: 1px solid #ddd;
        font-weight: bold;
    }

    th,
    td {
        border: 1px solid #ddd;
        padding: 2px;
        text-align: center;
        font-size: 10px;
    }

    tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    tr.error-row {
        background-color: #ffcccc;
    }

    .almacen-class {
        font-size: 20px;
        font-weight: bold;
        width: 100% !important;
    }
</style>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Farmacia\Resources/views/reports/saldoLoteCalc/saldoLoteCalcGroupedPdf.blade.php ENDPATH**/ ?>