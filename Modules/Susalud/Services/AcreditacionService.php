<?php

namespace Modules\Susalud\Services;

use Modules\Susalud\Models\Acreditacion;
use Modules\Susalud\Models\Transaction;

class AcreditacionService
{
    public function registerFromTransaction(Transaction $transaction): Acreditacion
    {
        $reqBean = $transaction->REQ_BEAN ?? [];
        $resBean = $transaction->RES_BEAN ?? [];

        $acreditacion = new Acreditacion();
        $acreditacion->NRO_AUTORIZACION = $resBean['nuAutorizacion'];
        $acreditacion->ID_TIPO_DOCUMENTO = $reqBean['tiDoPaciente'];
        $acreditacion->NUMERO_DOCUMENTO = $reqBean['nuDoPaciente'];
        $acreditacion->APELLIDO_PATERNO = $reqBean['apPaternoPaciente'];
        $acreditacion->APELLIDO_MATERNO = $reqBean['apMaternoPaciente'];
        $acreditacion->NOMBRES = $reqBean['noPaciente'];
        $acreditacion->CO_IAFAS = $resBean['idRemitente'];
        $acreditacion->CO_AFILIACION = $reqBean['coAfTitular'];
        $acreditacion->ID_PACIENTE = null;
        $acreditacion->ID_TRANSACTION = $transaction->ID;
        $acreditacion->save();

        return $acreditacion;
    }

    public function registerFromBean(array $bean): Acreditacion
    {
        $idCorrelativo = (int) $bean['idCorrelativo'];
        $transaction = Transaction::find($idCorrelativo);
        return $this->registerFromTransaction($transaction);
    }
}