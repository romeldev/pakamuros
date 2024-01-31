<?php

namespace Modules\SIS\Models;

use Illuminate\Database\Eloquent\Model;

class ARC01 extends Model
{
    public $timestamps = false;
    protected $table = 'a_rc01';
    protected $primaryKey = 'rc01_IdRegla';
    protected $connection = 'sqlsrv_sigh_sis';

    protected $fillable = [
        'rc01_IdRegla',
        'rc01_IdRM',
        'rc01_IdServicio',
        'rc01_IdComponente',
        'rc01_IdCondicion',
        'rc01_IdSexo',
        'rc01_EdadMin',
        'rc01_IdTipoEdadMin',
        'rc01_EdadMax',
        'rc01_IdTipoEdadMax',
        'rc01_IdEstado'
    ];

    public function detallesReglasConvenio()
    {
        return $this->belongsToMany(ADetalleReglaConvenio::class,'src_IdRegla','src_IdRCC','src_IdRCC','rcc_IdRCC');
    }
}
