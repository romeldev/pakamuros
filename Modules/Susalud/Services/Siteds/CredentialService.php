<?php

namespace Modules\Susalud\Services\Siteds;

class CredentialService
{
    public function getIpressCode(): string
    {
        $codigo = param('DATOS_GENERALES.CODIGO');
        if( trim($codigo) === '' ) {
            throw new \Exception('El código IPRESS del establecimiento no está configurado en los parámetros del sistema.');
        }
        $codigo = str_pad($codigo, 8, '0', STR_PAD_LEFT);
        return $codigo;
    }

    public function getIpressRuc(): string
    {
        $ruc = param('DATOS_GENERALES.RUC_EESS');
        if( trim($ruc) === '' ) {
            throw new \Exception('El RUC del establecimiento no está configurado en los parámetros del sistema.');
        }
        return $ruc;
    }

    public function getSusaludCode(): string
    {
        return "SUSALUD";
    }


    public function getRegafiUrl(): string
    {
        return 'http://app26.susalud.gob.pe:8081/path/to/ServiceAcreditacionWs?wsdl';
        return param('SUSALUD.REGAFI_URL');
    }

    public function getSitedsUsername(): string
    {
        return "usrsitedsclnt";
        return param('SUSALUD.REGAFI_USERNAME');
    }

    public function getSitedsPassword(): string
    {
        return "rLm2Ae8B/ow1Ye89nh2p1Vwt4AsdvyD+GFF3zmlF2Vc+R7INDfc/v2y6209sv/PQYRBMzIRJJ4ypV9FQJflaRbtLFlq3Vr2p1/WebaPG1VZQjY9bTA4sE5JvOx5dEnTyJ1tmCQt1D1a77Zp2BE/AmVNBvlUI+R/xD8pUbJiv5gk=|17ss56883ss48s5su6usaau99s54aul432us9l77a1s2u69u680l292luall67l3|FTYXs2L18kD7ipbxIrTPlgq+pwWIuU+4i/BxvdS17WB7TbIavD+c3vkHZMjP4G8p";
        return param('SUSALUD.REGAFI_PASSWORD');
    }
}
