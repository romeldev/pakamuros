<html>
  <?php
    ($headerPage = \App\Helpers\PDFHelper::getDatosEncabezadoPdf());
     $datosGenerales = \Modules\Common\Models\Parametro::where('Tipo', 'DATOS_GENERALES')->get();
        $getValue = function($codigo) use($datosGenerales) {
            return $datosGenerales->firstWhere('Codigo', $codigo)->ValorTexto ?? '';
        };

        $nombre =  $getValue('NOMBRE');
        $ruc =  $getValue('RUC_EESS');
        $direccion =  $getValue('DIRECCION');
        $telefono =  $getValue('TELEFONO');
        $logoHospital = logoHospital('base64');
        $logoRegion = logoRegion('base64');

 ?>

<body>
    <header>
        <table width="100%">
           
            <tr>
                <td width="100px" class="text-center">
                    <img src="<?php echo e($logoHospital); ?>" alt="logo" height="65px">
                </td>
                <td class="text-center">
                    <div style="font-size: 18px; font-family: 'Verdana', sans-serif; font-weight: bold;"><strong><?php echo e($headerPage->nombre_establecimiento); ?></strong></div>
                    <div style="font-size: 11px; font-family: 'Verdana', sans-serif;"><?php echo e($headerPage->direccion); ?></div>
                    <div style="font-size: 11px; font-family: 'Verdana', sans-serif;">TEL: <?php echo e($headerPage->telefono); ?></div>
                    <div style="font-size: 11px; font-family: 'Verdana', sans-serif;">RUC: <?php echo e($headerPage->ruc); ?></div>
                </td>
                <td width="100px" class="text-center">
                    <img src="<?php echo e($logoRegion); ?>" alt="logo" height="65px">
                </td>
            </tr>
        </table>
    </header>
    
        <table width="100%" >
        <thead>
            <tr>
                <th colspan="4" class="sub-title text-left">
                    DATOS DEL PACIENTE
                </th>
            </tr>
        </thead>
        <tr>
            <td width="50%" class="text-left">
                Apellidos y Nombres: <?php echo e($orden->ApellidosNombres); ?>

            </td>
            <td width="25%" class="text-left">
                <?php if($orden->IdPaciente != 0): ?>
                    Edad: <?php echo e($orden->Edad); ?>

                <?php endif; ?>
            </td>
            <td width="25%" class="text-left">
                N° H. C.: <?php echo e($orden->NroHistoriaClinica); ?>

            </td>
        </tr>
        <tr>
            <td width="50%">
                Servicio: <?php echo e($orden->DescripcionServicio); ?>

            </td>
            <td width="25%">
                Sexo: <?php echo e($orden->Sexo); ?>

            </td>
            <td width="25%">
                N° Cuenta: <?php echo e($orden->id_atencion); ?>

            </td>
        </tr>
        <?php
            $recogio = $orden->ultimaRecogida;
            $tomoMuestra = $orden->tomoMuestra;
        ?>
        <?php if($recogio): ?>
        <tr>
            <td class="text-left">Entregado a: <?php echo e($recogio->apell_nom); ?></td>
            <td class="text-left" colspan="2">Tomó muestra: <?php echo e($tomoMuestra->FullName); ?></td>
        </tr>
        <?php endif; ?>
    </table>
</body>

</html>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Laboratorio\Resources/views/reports/pdf/orden/header.blade.php ENDPATH**/ ?>