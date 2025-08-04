<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use Modules\His\Models\HisDiagnostico;

class TipoDocumento extends ModelSIGH
{
    protected $table = 'SIGH.dbo.TiposDocIdentidad'; // Asegúrate de que el nombre de la tabla sea correcto
    protected $connection = 'sigh';
    protected $primaryKey = 'IdDocIdentidad';

    protected $fillable = [
        'IdDocIdentidad',
        'Codigo',
        'Descripcion',
        'CodigoPKC',
        'CodigoSUNASA',
        'CodigoHIS',
        'CodigoSIS',
        'CodigoRefcon',
        'CodigoDiabetes',
        'CodigoSuSalud',
    ];

    protected $casts = [
        'IdDocIdentidad' => 'integer',
        'CodigoHIS' => 'integer',
        'CodigoSIS' => 'integer',
        'CodigoRefcon' => 'integer',
        'Codigo' => 'string',
        'CodigoSUNASA' => 'integer',
        // 'Descripcion'  => 'integer',
    ];
    public $incrementing = false; // No es autoincrementable
    public $timestamps = false; // Si no estás usando timestamps

    /**
     * Mutador para asegurarse de que 'Codigo' siempre se guarde en mayúsculas.
     */
    public function setCodigoAttribute($value)
    {
        $this->attributes['Codigo'] = strtoupper($value);
    }

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdDocIdentidad,
                'text'  => $item->Descripcion,
            ];
        });
    }
    public function saveData($request)
    {
        // Asigna la descripción al modelo
        $this->IdDocIdentidad = $request->IdDocIdentidad;
        $this->Codigo = $request->Codigo;
        $this->Descripcion = $request->Descripcion;
        $this->CodigoSUNASA = $request->CodigoSUNASA;
        $this->CodigoHIS = $request->CodigoHIS;
        $this->CodigoSIS = $request->CodigoSIS;
        $this->CodigoRefcon = $request->CodigoRefcon;
        $this->CodigoDiabetes = $request->CodigoDiabetes;
        $this->CodigoPKC = $request->CodigoPKC;
        $this->CodigoSuSalud = $request->CodigoSuSalud ?? null; // Maneja el nuevo campo opcional

        // Guarda el modelo (esto maneja tanto la creación como la actualización)
        $this->save();

        return $this;
    }
    public function deleteData()
    {
        $this->delete();
        return true;
    }
    public function tipoDocumento()
    {                                                   //actual            pk de la otra tabla
        return $this->belongsTo(HisDiagnostico::class, 'IdDocIdentidad', 'Id');
    }
}
