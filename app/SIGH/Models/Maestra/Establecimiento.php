<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class Establecimiento extends ModelSIGH {

    protected $table = 'Establecimientos';

    protected $primaryKey = 'IdEstablecimiento';

    protected $fillable = [
        'Codigo',
        'Nombre',
        'IdDistrito',
        'IdTipoSubsector',
        'IdTipo',
        'CodigoInstitucion',
        'CodigoClasificación',
        'codigoTipo',
        'CódigoDISA',
        'Dirección',
        'Cnorte',
        'Ceste',
        'Cota',
        'CodigoTipoCat',
        'Estado',
        'CodigoRed',
        'CodigoMicrorred',
        'Telefono',
        'Horario',
    ];

    protected $casts = [
        'IdDistrito' => 'integer',
        'IdTipo ' => 'integer',
    ];

    public function categoria()
    {
        return $this->belongsTo(CategoriaEstablecimiento::class, 'CodigoTipoCat', 'Idcategoria')->withDefault();
    }

    public function distrito()
    {
        return $this->belongsTo(Distrito::class, 'IdDistrito', 'IdDistrito')->withDefault();
    }

    public function getCodigoNombreAttribute()
    {
        return $this->Codigo . ' - ' . $this->Nombre;
    }

    public function getDescripcionUbigeoAttribute()
    {
        return $this->Distrito->Nombre.' - '.$this->Distrito->Provincia->Nombre.' - '.$this->Distrito->Provincia->Departamento->Nombre;
    }
}
