<?php

namespace Modules\Caja\Models;

use App\Models\Facturacion\Proveedor;
use App\Models\ModelBase;
use App\Services\ServicePersonData;
use App\Services\WsReniecMQ;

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

    public function proveedor()
    {
        return $this->hasOne(Proveedor::class, 'Ruc', 'number')->withDefault();
    }

    public static function findOrFetch($type, $number) : Person
    {
        if (!($type == 1 || $type == 6)) throw new \Exception("La busqueda solo se puede realizar por DNI o RUC.");

        $person = Person::where('number', $number)->whereType($type)->first();
        if ($person) return $person;
        $type_str = $type == 1 ? 'dni' : 'ruc';
        if ($type_str == 'dni') {
            $resp = WsReniecMQ::basicToPerson($number);
            if (!$resp || !$resp->success) throw new \Exception($resp->message);
            $data = (object)$resp->data;
            $person = new Person();
            $person->identity_document_type_id = $type;
            $person->number = $number;
            $person->name = $data->nombre_completo;
            $person->department_id = $data->ubigeo[0] ?? 0;
            $person->province_id = $data->ubigeo[1] ?? 0;
            $person->district_id = $data->ubigeo[2] ?? 0;
            $person->address = $data->direccion ?? "";
            $person->full_address = $data->direccion_completa ?? "";
            $person->condition = $data->condicion ?? 'HABIDO';
            $person->state = $data->estado ?? 'ACTIVO';
            $person->save();
            return $person;

        } else {
            $resp = (object)ServicePersonData::ruc( $number);
            if (!$resp || (!$resp->status && !$resp->data)) throw new \Exception("No se encontró información para el RUC ingresado.");
            if (!$resp->status) throw new \Exception("No se encontró información para el RUC ingresado.");
            $resp = (object)$resp->data;
            $person = new Person();
            $person->identity_document_type_id = $type;
            $person->number = $number;
            $person->name = $resp->razon_social;
            $person->department_id = 0;
            $person->province_id = 0;
            $person->district_id = $resp->ubigeo;
            $person->address = "";
            $person->full_address = "";
            $person->condition = $resp->condicion_domicilio;
            $person->state = $resp->estado_contribuyente;
            $person->save();
            $person->updateProveedor();
            return $person;
        }
    }

    public function updateProveedor()
    {
        if ($this->identity_document_type_id != 6) return;
        $proveedor = Proveedor::where('Ruc', $this->number)->first();
        if ($proveedor) {
            $proveedor->RazonSocial = $this->name;
            if (trim($this->full_address) != 0) {
                $proveedor->Direccion = $this->full_address;
            }
            $proveedor->save();
        } else {
            $proveedor = new Proveedor();
            $proveedor->Ruc = $this->number;
            $proveedor->RazonSocial = $this->name;
            $proveedor->Direccion = $this->full_address;
            $proveedor->save();
        }
    }
}
