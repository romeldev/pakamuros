<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;
use App\Services\CatalogoSis;
use Carbon\Carbon;
use Modules\SISPRO\Models\Maestra\Cpms;
use Modules\SISPRO\Models\Maestra\Diagnostico;
use Modules\SISPRO\Models\Maestra\Insumo;
use Modules\SISPRO\Models\Maestra\Medicamento;
use Modules\SISPRO\Models\Maestra\Servicio;

class SyncCatalogo extends ModelSISPRO {

    protected $table = 'sync_catalogos';

    protected $primaryKey =  'IdSyncCatalogo';

    public $incrementing = true;

    public $timestamps = false;

    protected $fillable = [
        'Nombre',
        'FechaActualizacion',
        'FechaConsulta',
        'FechaSincronizacion',
        'Payload',
    ];

    protected $casts = [
        'FechaActualizacion' => 'datetime',
        'FechaConsulta' => 'datetime',
        'FechaSincronizacion' => 'datetime',
        'Payload' => 'array',
    ];

    public static function fetch()
    {
        $catalogoSis =  new CatalogoSis();
        $resumen = $catalogoSis->fetch();

        if($resumen['success']) {
            $items = $resumen['data'];

            foreach($items as $item)
            {
                $fechaActualizacion = Carbon::createFromFormat('d/m/Y H:i', $item['fechaActualizacion']);

                SyncCatalogo::updateOrCreate(
                    ['Nombre' => $item['nombre']],
                    [
                        'FechaActualizacion' => $fechaActualizacion,
                        'FechaConsulta' => now()
                    ]
                );
            }
        }
    }

    public function syncServicios()
    {
        $catalogoSis =  new CatalogoSis();
        $res = $catalogoSis->fetch($this->Nombre);

        $payload['Fetch'] = [
            'success' => $res['success'],
            'message' => $res['message'],
        ];

        if($res['success']) {
            $data = $res['data'];
            $items = collect($data['datos']);

            $attached = 0;
            $detached = 0;
            $updated = 0;

            $detached = Servicio::whereNotIn('IdServicio', $items->pluck('cod'))->update(['Activo' => false]);

            foreach($items as $item)
            {
                $servicio = Servicio::updateOrCreate(
                    ['IdServicio' => $item['cod']],
                    [
                        'Descripcion' => $item['nom'],
                        'Activo' => true,
                    ]
                );
                if($servicio->wasRecentlyCreated) {
                    $attached++;
                } else {
                    $updated++;
                }
            }

            $payload['Work'] = [
                'detached' => $detached,
                'attached' => $attached,
                'updated' => $updated,
            ];

            $this->FechaSincronizacion = now();
        }

        $this->Payload = $payload;
        $this->save();
    }

    public function syncCpms()
    {
        $catalogoSis =  new CatalogoSis();
        $res = $catalogoSis->fetch($this->Nombre);

        $payload['Fetch'] = [
            'success' => $res['success'],
            'message' => $res['message'],
        ];

        if($res['success']) {
            $data = $res['data'];
            $items = collect($data['datos']);

            $attached = 0;
            $detached = 0;
            $updated = 0;

            $codigosActuales = Cpms::select('Codigo')->get()->pluck('Codigo');
            $codigosDiferentes = $codigosActuales->diff($items->pluck('cod'));

            $detached = Cpms::whereIn('Codigo', $codigosDiferentes)->update(['Activo' => false]);


            foreach($items as $item)
            {
                $model = Cpms::updateOrCreate(
                    ['Codigo' => $item['cod']],
                    [
                        'Descripcion' => $item['nom'],
                        'Activo' => true,
                    ]
                );
                if($model->wasRecentlyCreated) {
                    $attached++;
                } else {
                    $updated++;
                }
            }

            $payload['Work'] = [
                'detached' => $detached,
                'attached' => $attached,
                'updated' => $updated,
            ];

            $this->FechaSincronizacion = now();
        }

        $this->Payload = $payload;
        $this->save();
    }

    public function syncDiagnosticos()
    {
        $catalogoSis =  new CatalogoSis();
        $res = $catalogoSis->fetch($this->Nombre);

        $payload['Fetch'] = [
            'success' => $res['success'],
            'message' => $res['message'],
        ];

        if($res['success']) {
            $data = $res['data'];
            $items = collect($data['datos']);

            $attached = 0;
            $detached = 0;
            $updated = 0;

            $codigosActuales = Diagnostico::select('Codigo')->get()->pluck('Codigo');
            $codigosDiferentes = $codigosActuales->diff($items->pluck('cod'));

            $detached = Cpms::whereIn('Codigo', $codigosDiferentes)->update(['Activo' => false]);

            foreach($items as $item)
            {
                $model = Diagnostico::updateOrCreate(
                    ['Codigo' => $item['cod']],
                    [
                        'Descripcion' => $item['nom'],
                        'Activo' => true,
                    ]
                );
                if($model->wasRecentlyCreated) {
                    $attached++;
                } else {
                    $updated++;
                }
            }

            $payload['Work'] = [
                'detached' => $detached,
                'attached' => $attached,
                'updated' => $updated,
            ];

            $this->FechaSincronizacion = now();
        }

        $this->Payload = $payload;
        $this->save();
    }

    public function syncInsumos()
    {
        $catalogoSis =  new CatalogoSis();
        $res = $catalogoSis->fetch($this->Nombre);

        $payload['Fetch'] = [
            'success' => $res['success'],
            'message' => $res['message'],
        ];

        if($res['success']) {
            $data = $res['data'];
            $items = collect($data['datos']);

            $attached = 0;
            $detached = 0;
            $updated = 0;

            $codigosActuales = Insumo::select('Codigo')->get()->pluck('Codigo');
            $codigosDiferentes = $codigosActuales->diff($items->pluck('cod'));

            $detached = Insumo::whereIn('Codigo', $codigosDiferentes)->update(['Activo' => false]);

            foreach($items as $item)
            {
                $model = Insumo::updateOrCreate(
                    ['Codigo' => $item['cod']],
                    [
                        'Nombre' => $item['nom'],
                        'Activo' => true,
                    ]
                );
                if($model->wasRecentlyCreated) {
                    $attached++;
                } else {
                    $updated++;
                }
            }

            $payload['Work'] = [
                'detached' => $detached,
                'attached' => $attached,
                'updated' => $updated,
            ];

            $this->FechaSincronizacion = now();
        }

        $this->Payload = $payload;
        $this->save();
    }

    public function syncMedicamentos()
    {
        $catalogoSis =  new CatalogoSis();
        $res = $catalogoSis->fetch($this->Nombre);

        $payload['Fetch'] = [
            'success' => $res['success'],
            'message' => $res['message'],
        ];

        if($res['success']) {
            $data = $res['data'];
            $items = collect($data['datos']);

            $attached = 0;
            $detached = 0;
            $updated = 0;

            $codigosActuales = Medicamento::select('Codigo')->get()->pluck('Codigo');
            $codigosDiferentes = $codigosActuales->diff($items->pluck('cod'));

            $detached = Medicamento::whereIn('Codigo', $codigosDiferentes)->update(['Activo' => false]);

            foreach($items as $item)
            {
                $model = Medicamento::updateOrCreate(
                    ['Codigo' => $item['cod']],
                    [
                        'Nombre' => $item['nom'],
                        'Activo' => true,
                    ]
                );
                if($model->wasRecentlyCreated) {
                    $attached++;
                } else {
                    $updated++;
                }
            }

            $payload['Work'] = [
                'detached' => $detached,
                'attached' => $attached,
                'updated' => $updated,
            ];

            $this->FechaSincronizacion = now();
        }

        $this->Payload = $payload;
        $this->save();
    }
}
