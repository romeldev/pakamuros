<?php

namespace Modules\Odonto\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;

class Evaluacion extends ModelBase
{

    protected $table = "SISJAEN.dbo.OdontoEvaluaciones";

    protected $fillable = [
        "cuenta_id",
        "evaluacion_id",
        "cons_azucar_id",
        "estado_higiene_id",
        "exp_caries_id",
        "nivel_riesgo_id",
        "oclusion_id",
        "indice_pb",
        "indice_pc",
        "iho_s",
        "cariados",
        "obturados",
        "perdidos",
        "extraer",
        "cpod_ceod",
        "observaciones",
        "IdUsuarioRegistra"
    ];

    protected $casts = [
        "cons_azucar_id" => "integer",
        "estado_higiene_id" => "integer",
        "exp_caries_id" => "integer",
        "nivel_riesgo_id" => "integer",
        "indice_pb" => "integer",
        "indice_pc" => "integer",
        "iho_s" => "integer",
        "cariados" => "integer",
        "obturados" => "integer",
        "perdidos" => "integer",
        "cpod_ceod" => "integer",
        "extraer" => "integer",
        "oclusion_id" => "integer",
    ];

    public function indiceHigieneOral()
    {
        return $this->hasMany(IndHigOralSimp::class, 'evaluacion_id');
    }

    public function consumoAzucar()
    {
        return $this->belongsTo(ConsumoAzucar::class, 'cons_azucar_id')->withDefault();
    }

    public function estadoHigiene()
    {
        return $this->belongsTo(EstadoHigiene::class, 'estado_higiene_id')->withDefault();
    }

    public function experienciaCaries()
    {
        return $this->belongsTo(ExperienciaCarie::class, 'exp_caries_id')->withDefault();
    }

    public function nivelRiesgo()
    {
        return $this->belongsTo(RiesgoCarie::class, 'nivel_riesgo_id')->withDefault();
    }

    public function condicionesDientes()
    {
        return $this->hasMany(CondicionDiente::class, 'evaluacion_id');
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'cuenta_id', 'IdCuentaAtencion');
    }

    public function oclusion()
    {
        return $this->belongsTo(Oclusion::class, 'oclusion_id')->withDefault();
    }

    public function getResumenCondicionesDentalesAttribute()
    {
        $condiciones = [];
        $condicionesDentales = $this->condicionesDientes->where('condicion.parent_id', '!=', 1);
        $condicionesDentales->groupBy('diente_id')->each(function ($item) use(&$condiciones) {
            $item->groupBy('condicion_id')->each(function ($item) use(&$condiciones) {
                $cond = $item->first()->condicion;
                $idCond = $cond->id;
                if (isset($condiciones[$idCond])) {
                    $condiciones[$idCond]['cantidad'] += 1;
                } else {
                    $condiciones[$idCond] = [
                        'id' => $idCond,
                        'condicion' => $cond->toArray(),
                        'cantidad' => 1,
                    ];
                }
            });
        });
        return $condiciones;
    }

    public function storeOrUpdate($data)
    {
        $action = isset($this->id) ? 'M' : 'A';
        $this->cuenta_id = $data['CuentaId'];
        $this->cariados = $data['Cariados'];
        $this->obturados = $data['Obturados'];
        $this->extraer = $data['Extraer'];
        $this->perdidos = $data['Perdidos'];
        $this->cpod_ceod = $data['CPOD_CEOD'];
        $this->oclusion_id = $data['OclusionId'];
        $this->exp_caries_id = $data['ExpCariesId'];
        $this->cons_azucar_id = $data['ConsAzucarId'];
        $this->estado_higiene_id = $data['EstadoHigieneId'];
        $this->nivel_riesgo_id = $data['NivelRiesgoId'];
        $this->indice_pb = $data['IndicePB'];
        $this->indice_pc = $data['IndicePC'];
        $this->iho_s = $data['ihoS'];
        $this->observaciones = $data['Observaciones'];
        if ($action == 'A') {
            $this->IdUsuarioRegistra = auth()->id();
        }
        $this->save();
        //SAVE INDICE HIGIENE ORAL
        // IndHigOralSimp::storeOrUpdate($data['IndiceHigieneOralSimple'], $this->id);
        // SAVE CONDICIONES DENTALES
        $this->condicionesDientes()->delete();
        CondicionDiente::storeCondicionesDientes($data['DientesIni'], $this->id);
        auditSIGH($this, $action);

        return $this;
    }
}
