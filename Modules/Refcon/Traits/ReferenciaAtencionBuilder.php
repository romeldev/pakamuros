<?php

namespace Modules\Refcon\Traits;

use Modules\Refcon\Services\RefconServiceImpl;

trait ReferenciaAtencionBuilder {

    public function referenciaBuilder($paginaActual = 1, $totalPaginas = null){

        $CodigoEstab = param('DATOS_GENERALES.CODIGO');
        $NroDocumento = $this->Paciente->NroDocumento;
        $IdTipoDocumento = $this->Paciente->DocIdentidad->CodigoRefcon;


        $consultaReferencias = (new RefconServiceImpl())
            ->consultaReferencia($CodigoEstab, $IdTipoDocumento, $NroDocumento, $paginaActual, 2);
        //dd($consultaReferencias);

        if ($totalPaginas === null && isset($consultaReferencias['paginate']['paginas'])) {
            $totalPaginas = (int) $consultaReferencias['paginate']['paginas'];
        }

        $referenciasOrigen = collect($consultaReferencias['data'] ?? []);

        $referenciaOrigen = $referenciasOrigen->filter(function ($item) {
            $_ipress = (int) $item->CodigoIpressOrigen;
            $_numero = $item->NumeroReferencia;
            $_parts = explode('-', $_numero);
            $_correlativo = (int) end($_parts);

            $ipress = (int) $this->DatosAdicionales->EstablecimientoOrigen->Codigo;
            $numero = $this->DatosAdicionales->NroReferenciaOrigen;
            $parts = explode('-', $numero);
            $correlativo = (int) end($parts);

            return $_ipress === $ipress && $_correlativo === $correlativo;
        })->first();


        if ($referenciaOrigen) {
            return $referenciaOrigen;
        }


        if ($paginaActual < $totalPaginas) {
            return $this->referenciaBuilder($paginaActual + 1, $totalPaginas);
        }

    
        return null;

        //return $referenciaOrigen;

    }

}