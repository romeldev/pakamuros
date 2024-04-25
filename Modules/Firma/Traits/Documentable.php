<?php

namespace Modules\Firma\Traits;

use Modules\Firma\Models\Documento;
use Ramsey\Uuid\Uuid;

trait Documentable
{
    public function documento()
    {
        return $this->morphOne(Documento::class, 'documentable', 'DocumentableType', 'DocumentableId')->withDefault();
    }

    public function saveDocumento($content, $config=null)
    {
        if(!$this->Documento->IdDocumento) {
            $this->Documento->Uuid = Uuid::uuid4()->toString();
            $this->Documento->Config = $config;
            $this->Documento->FechaCreacion = now()->format('d-m-Y');
            $this->Documento->FechaActualizacion = now()->format('d-m-Y');
            $this->Documento->Original = $content;
            $this->Documento->save();
        }else {
            if($this->Documento->Firmado) throw new \Exception('El documento ya ha sido firmado');
            $this->Documento->Config = $config;
            $this->Documento->FechaActualizacion = now();
            $this->Documento->Original = $content;
            $this->Documento->save();
        }
        
        return $this->Documento;
    }
}
