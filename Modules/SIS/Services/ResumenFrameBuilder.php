<?php

namespace Modules\SIS\Services;

use Modules\SISPRO\Models\Resumen;

class ResumenFrameBuilder extends AbstractDetailFrameBuilder
{
    public function build(object $resumen, bool $toString = true)
    {
        if (!$resumen instanceof Resumen) {
            throw new \InvalidArgumentException("Expected instance of ".Resumen::class);
        }

        $data = [];

        // 1. Año (4 dígitos)
        $data[1] = $resumen->Anio;

        // 2. Mes (2 dígitos) p.ej. "01" es "Enero"
        $data[2] = $resumen->Mes;

        // 3. Numero de Envío (5 dígitos) p.ej. "00001"
        $data[3] = $resumen->NroEnvio;

        // 4. Nombre del Paquete (incluyendo la extensión .zip)
        $data[4] = $resumen->NombrePaquete;

        // 5. Versión de la Trama
        $data[5] = $resumen->VersionTrama;

        // 6. Cantidad de registros del archivo ATENCION.txt
        $data[6] = $resumen->CantATE;

        // 7. Cantidad de registros del archivo ATENCIONSMI.txt
        $data[7] = $resumen->CantSMI;

        // 8. Cantidad de registros del archivo ATENCIONDIA.txt
        $data[8] = $resumen->CantDIA;

        // 9. Cantidad de registros del archivo ATENCIONMED.txt
        $data[9] = $resumen->CantMED;

        // 10. Cantidad de registros del archivo ATENCIONINS.txt
        $data[10] = $resumen->CantINS;

        // 11. Cantidad de registros del archivo ATENCIONPRO.txt
        $data[11] = $resumen->CantPRO;

        // 12. Cantidad de registros del archivo ATENCIONSER.txt
        $data[12] = $resumen->CantSER;

        // 13. Cantidad de registros del archivo ATENCIONRN.txt
        $data[13] = $resumen->CantNRN;

        // 14. Cantidad de registros del archivo ATENCIONTRA.txt
        $data[14] = $resumen->CantTRA;

        // 15. Cantidad de registros del archivo ATENCIONVIA.txt
        $data[15] = $resumen->CantVIA;

        // 16. Cantidad de registros del archivo ATENCIONOTRG.txt
        $data[16] = $resumen->CantOTRG;

        // 17. Nombre del Aplicativo
        $data[17] = $resumen->NombreApp;

        // 18. Versión del Aplicativo
        $data[18] = $resumen->VersionApp;

        // 19. Versión de envío
        $data[19] = $resumen->VersionEnvio;

        // 20. Tipo de documento del responsable de envío (1=DNI, 3=CE)
        $data[20] = $resumen->IdTipoDocEmisor;

        // 21. Número de documento del responsable de envío
        $data[21] = $resumen->NroDocEmisor;

        return $toString ? implode("\n", $data) : $data;
    }
}
