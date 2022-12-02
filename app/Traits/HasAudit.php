<?php

namespace App\Traits;

use App\SIGH\Models\Common\Auditoria;

trait HasAudit
{
    public function getAuditModelId()
    {
        return $this->auditModelId?? $this->getKeyName();
    }

    public function getAuditModelIdValue()
    {
        return $this->attributes[$this->getAuditModelId()];
    }

    public function getAuditModelTableValue()
    {
        return $this->auditModelTable?? $this->getTable();
    }

    public static function boot()
    {
        parent::boot();
        static::created(function ($item) {
            $modelId = $item->getAuditModelIdValue();
            $modelTable = $item->getAuditModelTableValue();
            $x = Auditoria::Agregar(userId(),'A', $modelId, $modelTable);
            // dd('saved', $x->toArray());
        });

        static::updated(function ($item) {
            $modelId = $item->getAuditModelIdValue();
            $modelTable = $item->getAuditModelTableValue();
            $x = Auditoria::Agregar(userId(),'M', $modelId, $modelTable);
            // dd('updated', $x->toArray());
        });

        static::deleted(function ($item) {
            $modelId = $item->getAuditModelIdValue();
            $modelTable = $item->getAuditModelTableValue();
            $x = Auditoria::Agregar(userId(),'E', $modelId, $modelTable);
            // dd('deleted', $x->toArray());
        });
    }
}
