<?php
    $usuarioImprime = getUserAuth()->ApellidosNombres ?? 'Desconocido';
?>
<!DOCTYPE html>
<html lang="en">

<body>
    <table width="100%">
        <thead>
            <tr>
                <th colspan="2">PRODUCTO FARMACÉUTICO</th>
                <th style="border-top: none;"></th>
                <th colspan="4">INGRESOS</th>
                <th colspan="8">SALIDAS</th>
                <th style="border-top: none; border-right: none;"></th>
            </tr>
            <tr>
                <th width="6%">CÓDIGO</th>
                <th width="37%" style="text-align: left;">NOMBRE</th>
                <th width="4.5%">SALDO PREV.</th>
                <th width="4.5%">PREC.VTA</th>
                <th width="4%">INGRE(a)</th>
                <th width="4%">DEV(b)</th>
                <th width="4%">(a) + (b)</th>
                <th width="4%">VENTAS</th>
                <th width="4%">SIS</th>
                <th width="4%">SOAT</th>
                <th width="4%">CONV</th>
                <th width="4%">CRED. HOSP.</th>
                <th width="4%">INTER SANIT</th>
                <th width="4%">OTRAS SAL</th>
                <th width="4%">TOTAL SALIDAS</th>
                <th width="4%">SALDO FINAL</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $records; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="with-border">
                    <td><?php echo e($item['Codigo']); ?></td>
                    <td style="text-align: left;"><?php echo e($item['Insumo']); ?></td>
                    <td><?php echo e($item['SaldoPrevio']); ?></td>
                    <td><?php echo e(formatMoney($item['PrecioOperacion'])); ?></td>
                    <td><?php echo e($item['Ingreso']); ?></td>
                    <td><?php echo e($item['Devolucion']); ?></td>
                    <td><?php echo e($item['Ingreso'] + $item['Devolucion']); ?></td>
                    <td><?php echo e($item['Venta']); ?></td>
                    <td><?php echo e($item['Sis']); ?></td>
                    <td><?php echo e($item['Soat']); ?></td>
                    <td><?php echo e($item['OtrosConv']); ?></td>
                    <td><?php echo e($item['CredHosp']); ?></td>
                    <td><?php echo e($item['InterSan']); ?></td>
                    <td><?php echo e($item['OtrasSal']); ?></td>
                    <td><?php echo e($item['Total']); ?></td>
                    <td><?php echo e($item['StockFin']); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</body>

</html>
<style>
    th {
        font-size: 9px;
        font-weight: normal;
    }

    .with-border td {
        text-align: center;
        border: 1px solid #ababab
    }

    .documentosc {
        border: 1px solid #ffffff;
        background-color: #f2f2f2;
    }

    table.with-bg th {
        border: 1px solid #ddd;
    }

    .with-bg tr th,
    .with-bg tr td {
        border: 1px solid #ddd;
        padding: 2px;
    }

    .with-bg tr:nth-child(even) {
        background-color: #f2f2f2;
    }
</style>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Farmacia\Resources/views/reports/ICIDiario/body.blade.php ENDPATH**/ ?>