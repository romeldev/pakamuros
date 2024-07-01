<?php

namespace App\Models\Farmacia;

use Illuminate\Database\Eloquent\Model;
use Modules\Farmacia\Models\MovIngreso;
use Modules\Farmacia\Models\FarmMovimiento;
use Carbon\Carbon;

class FarmAlmacen extends Model
{
    protected $primaryKey   = "idAlmacen";
    protected $connection   = "sqlsrv_sigh";
    protected $table = 'farmAlmacen';
    public $incrementing = false;

    protected $casts = [
        "idAlmacen"         => "integer",
        "idEstado"          => "integer",
        "idTipoLocales"     => "string",
        "idTipoSuministro"  => "integer",
        "regenerarDias"     => "integer",
    ];

    public function scopeOnlyFarm($query)
    {
        return $query->where('idTipoLocales', 'F');
    }

    public function almacen()
    {
        return $this->belongsTo(FarmMovimiento::class, 'idAlmacenDestino', 'idAlmacen');
    }

    public function ingresos()
    {
        return $this->hasMany(FarmMovimiento::class, 'idAlmacenDestino', 'idAlmacen');
    }

    public function storeDetallesAlmacen($detalles)
    {
        if (count($detalles) == 0) {
            throw new \Exception("No existe productos");
        }
        $currentDate = Carbon::now()->format('d-m-Y H:i:s');
        $lnItem = 1;
        $newMovDetalles = collect([]);
        foreach ($detalles as $key => $detalle) {
            $detalle['IdAlmacen'] = $this->idAlmacen;
         //   $detalle['MovNumero'] = $this->MovNumero;
         //   $detalle['FechaMovimiento'] = $currentDate;
           // $detalle['Item'] = $lnItem;
            // $farmMov = MovIngreso::storeDetalles($detalle);
            $lnItem++;
            // $newMov->push($farmMov);
        }
        return 'oks';
    }

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('descripcion')
        ->get()
        ->transform(function ($item) {
            return [
                'value'         => $item->idAlmacen,
                'text'          => $item->descripcion,
                'TipoAlmacen'   => $item->idTipoLocales,
                'TipoSuministro'=> $item->idTipoSuministro,
            ];
        });
    }

    public function saveData($request)
    {
      //  $action = 'A';
        $this->idAlmacen = $request['idAlmacen'];
      //  $this->idTipoConcepto = $request['IdTipoConcepto'];
        // $this->DocumentoIdtipo = $request['DocumentoIdTipo'];
        // $this->DocumentoNumero = $request['DocumentoNumero'];
        // $this->Observaciones = $request['Observaciones'];
        // $this->Total = $request['Total'];

        $this->save();
      //  auditSIGH($this->AuditTabla, $action, 0);
        return $this;
    }
}
