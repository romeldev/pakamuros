
    <?php
        $logoHospital = logoHospital('base64');
    ?>
<?php $__env->startSection('content'); ?>
    <div class="pl-67 pt-2">
        <table>
            <tbody>
                <tr>
                    <td>
                        <div class="content-size">
                            <svg viewBox="0 0 220 65">
                                <text>
                                    <tspan x="10" y="10" font-size="10"><?php echo e($data['paciente_text']); ?></tspan>
                                    <tspan x="10" y="20" font-size="10">HC: <?php echo e($data['nroDoc']); ?></tspan>
                                    <tspan x="10" y="30" font-size="10">SEXO : <?php echo e($data['sexo']); ?></tspan>
                                    <tspan x="10" y="40" font-size="10">F.NAC: <?php echo e($data['fechaNacimiento']); ?>

                                    </tspan>
                                    <tspan x="10" y="50" font-size="10">F.ING :
                                        <?php echo e($data['fechaHoraIngreso']); ?>

                                    </tspan>
                                    <tspan x="7" y="60" font-size="10">
                                        <?php echo e(trim(strtoupper($data['servicio']))); ?>

                                    </tspan>
                                </text>
                                
                            </svg>
                        </div>
                    </td>
                    <td class="pt-4">
                        <?php if($logoHospital): ?>
                            <img src="<?php echo e($logoHospital); ?>" alt="Logo" style="width: 45px; height: 45px;">
                        <?php endif; ?>
                        <!--img src="<?php echo e(public_path('img/hosp-svg.jpg')); ?>" alt="" style="width: 100px; height: 35px;"-->
                    </td>
                    <td class="pl-30 pt-4">
                        <img src=<?php echo e('data:image/png;base64,' . DNS1D::getBarcodePNG($data['nroDoc'], 'C128')); ?>

                            alt="barcode" width="50" height="20" />
                        <span><?php echo e($data['hc']); ?></span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('hospitalizacion::zebra.brazalete', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\pakamuros\Modules/Hospitalizacion\Resources/views/zebra/neonato.blade.php ENDPATH**/ ?>