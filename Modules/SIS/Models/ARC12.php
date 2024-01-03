<?php

namespace Modules\SIS\Models;

use App\Models\ModelSIS;

class ARC12 extends ModelSIS
{
    protected $primaryKey   = null;
    protected $table = 'a_rc12';

    protected $fillable     = [
        "rc12_IdRc12",
        "rc12_IdRM",
        "rc12_IdServicio",
        "rc12_ControlCantidad",
        "rc12_MedIns",
        "rc12_ApoDiag",
        "rc12_IdEstado"
    ];

    protected $casts = [
        'rc12_IdRc12' => 'integer',
        'rc12_IdRM' => 'integer',
        'rc12_ControlCantidad' => 'integer',
        'rc12_MedIns' => 'boolean',
        'rc12_ApoDiag' => 'boolean',
        'rc12_IdEstado' => 'boolean'
    ];

    public function scopeSISFiltro($query)
    {
        return $query->whereHas('DetallesReglasConvenio', function ($query) {
            $query->where('rcc_IdRCC', '012')
                ->where('rcc_IdConvenio', '0');
        });
    }

    public function ServicioConvenios()
    {
        return $this->hasMany(ServicioConvenio::class, 'src_IdRegla', 'rc12_IdRc12');
    }

    public function DetallesReglasConvenio()
    {
        return $this->belongsToMany(ADetalleReglaConvenio::class, 'a_serviciosconvenio', 'src_IdRegla', 'src_IdRCC', 'rc12_IdRc12', 'rcc_IdRCC');
    }

    // public function AdetallesReglasConvenio(){
    //     //a traves de ServicioConvenios
    //     return $this->hasManyThrough(ADetalleReglaConvenio::class,ServicioConvenio::class,'src_IdRegla','rcc_IdRCC','rc12_IdRc12','src_IdRCC');
    // }
}
