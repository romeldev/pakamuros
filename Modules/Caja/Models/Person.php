<?php

namespace Modules\Caja\Models;

use App\Models\Facturacion\Proveedor;
use App\Models\ModelBase;

class Person extends ModelBase
{
    protected $table        = "persons";

    protected $fillable     = [
        'identity_document_type_id',
        'number',
        'name',
        'department_id',
        'province_id',
        'district_id',
        'address',
        'full_address',
        'condition',
        'state',
        'email',
    ];

    public function scopeWhereType($query, $type)
    {
        return $query->where('identity_document_type_id', $type);
    }

    public function updateProveedor(){
        if ($this->identity_document_type_id == 6) {
            $proveedor = Proveedor::where('Ruc', $this->number)->first();
            if ($proveedor) {
                $proveedor->RazonSocial = $this->name;
                $proveedor->Direccion = $this->full_address;
                $proveedor->save();
            }else{
                $proveedor = new Proveedor();
                $proveedor->Ruc = $this->number;
                $proveedor->RazonSocial = $this->name;
                $proveedor->Direccion = $this->full_address;
                $proveedor->save();
            }
        }
    }
}
