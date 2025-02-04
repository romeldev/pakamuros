<!DOCTYPE html>
<html>
<?php ($detalles = $document->DetallesView); ?>
<?php ($resource = needle($document->toResource())); ?>

<body>
    <?php if($document->IdEstadoComprobante != 4): ?>
        <watermarktext content="<?php echo e($resource->estadoComprobante_text); ?>" alpha="0.5" />
    <?php endif; ?>
    <?php echo $__env->make('pdf.common.header_ticket', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <table width="100%">
        <tr>
            <td class="text-center">
                <strong><span class="font-size-10"><?php echo e($document->TipoComprobanteText); ?></span></strong> <br>
                <strong class="font-size-12"><?php echo e($resource->NroSerie); ?>-<?php echo e($resource->NroDocumento); ?></strong> <br>
            </td>
        </tr>
    </table>
    <hr class="line" style="margin: 4px">
    <div>
        <span class="font-size-11">
            F.EMISIÓN: <?php echo e(date('d-m-Y', strtotime($resource->FechaCobranza))); ?>

            HORA: <?php echo e(date('h:i A', strtotime($resource->FechaCobranza))); ?>

        </span><br>
        <span class="font-size-11">
            <?php echo e($resource->tipo_doc_receptor); ?>:
            <?php echo e($resource->nro_doc_receptor); ?>

        </span><br>
        <span class="font-size-11">
            CLIENTE: <?php echo e(capitalize($resource->razon_social_receptor)); ?>

        </span><br>
        <span class="font-size-11">
            PACIENTE: <?php echo e(capitalize($resource->paciente_text ?? $resource->RazonSocial)); ?>

        </span><br>
        <?php if($resource->paciente_text): ?>
            <span class="font-size-11">
                N°ARCHIVO: <?php echo e($resource->NroHistoriaClinica); ?>

            </span><br>
            <span class="font-size-11">
                N°CUENTA: <?php echo e($resource->IdCuentaAtencion); ?>

            </span><br>
        <?php endif; ?>
    </div>
    <table width="100%" style="page-break-inside: auto!important;" class="no-collapse">
        <thead>
            <tr>
                <td class="text-left font-size-9 border-bottom border-top" width="15%">CANT</td>
                <td class="font-size-9 border-bottom border-top text-left">CONCEPTO</td>
                <td class="text-left font-size-9 border-bottom border-top" width="20%">P.UNIT</td>
                <td class="text-left font-size-9 border-bottom border-top" width="20%">IMPORTE</td>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $detalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <?php ($detalle = needle($detalle)); ?>
                    <td class="style-detalles align-top text-left"><?php echo e($detalle->Cantidad); ?>

                    </td>
                    <td class="style-detalles text-left"><?php echo e($detalle->Nombre); ?></td>
                    <td class="style-detalles align-top text-left"><?php echo e(formatMoney($detalle->PrecioUnitario)); ?></td>
                    <td class="text-left style-detalles align-top"><?php echo e(formatMoney($detalle->Total)); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </tbody>
        <tbody>
            <tr>
                <td colspan="3" class="text-right font-size-9 border-top pr-2">SUBTOTAL</td>
                <td class="text-left font-size-9 border-top"><?php echo e($resource->SubTotal); ?></td>
            </tr>
            <tr>
                <td colspan="3" class="text-right font-size-9 pr-2">IGV</td>
                <td class="text-left font-size-9"><?php echo e($resource->IGV); ?></td>
            </tr>
            <tr>
                <td colspan="3" class="text-right font-size-9 pr-2">Adelantos</td>
                <td class="text-left font-size-9"><?php echo e($resource->Adelantos); ?></td>
            </tr>
            <tr>
                <td colspan="3" class="text-right font-size-9 border-bottom pr-2">Exoneraciones</td>
                <td class="text-left font-size-9 border-bottom"><?php echo e($resource->Exoneraciones); ?></td>
            </tr>
            <tr>
                <td colspan="3" class="text-right font-size-9 pr-2">TOTAL</td>
                <td class="text-left font-size-9">S/ <?php echo e($resource->Total); ?></td>
            </tr>
        </tbody>
        <tbody>
            <tr>
                <td colspan="4" class="text-center font-size-9 border-top">SON:
                    <?php echo e(formatMoneyToLetter(sunatMoney($resource->Total))); ?> SOLES</td>
            </tr>
        </tbody>
    </table>

    <table class="mt-10" width="100%">
        <tbody>
            <tr>
                <td class="font-size-9">Cajero(a): <?php echo e($resource->cajero_nombre); ?></td>
            </tr>
            <tr>
                <td class="font-size-9">Caja: <?php echo e($resource->caja_text); ?></td>
            </tr>
            <tr>
                <td>
                    <span class="ml-2">
                        <?php if($resource->IdPreventa && $resource->idFarmacia): ?>
                            PV: <?php echo e($resource->IdPreventa); ?>F
                        <?php endif; ?>
                        <?php if($resource->IdOrdenPago): ?>
                            OP: <?php echo e($resource->IdOrdenPago); ?>

                        <?php endif; ?>
                    </span>
                </td>
            </tr>
        </tbody>
    </table>
    <table class="mt-10" width="100%">
        <tbody>
            <tr>
                <td class="font-size-9">
                    Observaciones: <?php echo e($document->Observaciones); ?>

                </td>
            </tr>
        </tbody>
    </table>
    <table class="mt-10" width="100%">
        <tbody>
            <tr>
                <td class="text-center pt-20">
                    <img src=<?php echo e('data:image/png;base64,' . DNS2D::getBarcodePNG($document->getQRInformation(), 'QRCODE')); ?>

                        alt="QRCODE" width="150" height="150" style="vertical-align:bottom" />
                </td>
            </tr>
            <tr>
                <td class="text-center font-size-9">CODÍGO HASH:
                    <?php echo e(hash('ripemd160', $document->getQRInformation())); ?>

                </td>
            </tr>
            <tr>
                <td class="text-center font-size-9  pt-20">Representación impresa de la boleta de venta electrónica
                </td>
            </tr>
            <tr>
                <td class="text-center font-size-9">Autorizado mediante Resolución de Intendencia N°
                    000128-2021/SUNAT
                </td>
            </tr>
        </tbody>
    </table>
</body>
<style>
    .style-detalles {
        font-size: 9px;
    }

    span {
        font-size: 9px;
    }
</style>

</html>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Caja\Resources/views/pdf/ticket.blade.php ENDPATH**/ ?>