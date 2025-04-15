<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;
use Awobaz\Compoships\Compoships;
use App\SIGH\Models\Common\RecetaFarm;
use App\SIGH\Models\Maestra\RecetaEstadoDetalle;
use App\SIGH\Models\Facturacion\CatalogoServicio;

class RecetaCabeceraUltima extends ModelBase
{

    use Compoships;

    protected $table = 'cqx_RecetaCabeceraUltima';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'IdRecetaGeneral',
        'IdReceta',
        'FechaRegistro'

    ];

    protected $casts = [
        'id' => 'integer',
        'IdRecetaGeneral' => 'integer',
        'IdReceta' => 'integer',

    ];
    public function receta()
    {
        return $this->belongsTo(RecetaFarm::class, 'IdReceta', 'IdReceta');
    }
    public function recetaDetalle()
    {
        return $this->belongsTo(RecetaGeneral::class, 'IdRecetaGeneral', 'IdRecetaGeneral');
    }
    public function detalles()
    {
        return $this->hasMany(RecetaDetalleUltima::class, 'IdRecetaCabeceraUltima', 'id');
    }

    // public function saveDataRecetaUltima($request)
    // {
    //     // Verificar si es un Request o stdClass y obtener los valores correctamente
    //     $idReceta = is_object($request) ? ($request->idReceta ?? null) : ($request['idReceta'] ?? null);
    //     $idItem = is_object($request) ? ($request->idItem ?? null) : ($request['idItem'] ?? null);
    //    $IdViaAdministracion = is_object($request) ? ($request->IdViaAdministracion ?? null) : ($request['IdViaAdministracion'] ?? null);
    //     $DosisUnitaria = is_object($request) ? ($request->DosisUnitaria ?? null) : ($request['DosisUnitaria'] ?? null);

    //     // Si el registro no existe, crearlo
    //     if (!$this->id) {
    //         $this->idReceta = $idReceta;
    //         $this->idItem = $idItem;
    //         $this->IdViaAdministracion = $IdViaAdministracion;
    //         $this->DosisUnitaria = $DosisUnitaria;
    //         $this->FechaRegistro = now();
    //     } else {
    //         // Si el registro ya existe, actualizar los valores
    //         $this->IdViaAdministracion = $IdViaAdministracion ?? $this->IdViaAdministracion;
    //         $this->DosisUnitaria = $DosisUnitaria ?? $this->DosisUnitaria;
    //     }
    //     dd([
    //         'idReceta' => $idReceta,
    //         'idItem' => $idItem,
    //         'IdViaAdministracion' => $IdViaAdministracion,
    //         'DosisUnitaria' => $DosisUnitaria,
    //         'FechaRegistro' => now(),
    //     ]);

    //     // Guardar cambios
    //     $this->save();

    //     return $this;
    // }




}
