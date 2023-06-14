<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Mpdf\Tag\Dd;

class Prueba extends Model
{
    /**
     * Indica si el modelo tiene marcas de tiempo.
     *
     * @var bool
     */

    public $timestamps = false;

    /**
     * Tabla asociada con el modelo.
     *
     * @var string
     */

    protected $table = 'Pruebas';

    /**
     * PrimaryKey asociada con la tabla.
     *
     * @var string
     */

    protected $primaryKey = 'IdPrueba';

    /**
     * Nombre de conexion del modelo.
     *
     * @var string
     */
    protected $connection = 'sqlsrv';

    protected $hidden = ['pivot'];
    protected $with = ['parentvalrefdet'];
    protected $appends = ['previos_res','in_sync'];

    protected $orderBy = 'Orden';
    protected $orderDirection = 'DESC';

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'DatosCombo' => 'array',
        'TieneValorReferencial' => 'boolean',
        'EsPlantilla' => 'boolean',
        'MinimoValorReferencial' => 'double',
        'MaximoValorReferencial' => 'double',
        'tiene_val_ref_det' => 'boolean',
        'val_ref_det' => 'array',
    ];
    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'IdPrueba',
        'Descripcion',
        'Orden',
        'Medida',
        'TieneValorReferencial',
        'EsPlantilla',
        'TipoValorReferencial',
        'MinimoValorReferencial',
        'MaximoValorReferencial',
        'Metodo',
        'TipoCampo',
        'DatosCombo',
        'clave_p',
        'tiene_val_ref_det',
        'val_ref_det',
        'adicional',
    ];


    public function getPreviosResAttribute()
    {
        return null;
    }
    public function getInSyncAttribute()
    {
        return false;
    }

    public function getResulPrevios()
    {
        if (!isset($this->clave_p)) return '';
        $res =  DB::select("SET NOCOUNT ON; EXEC hgj_previously_result_in_prueba ?,?,?", [$this->IdPrueba, $this->clave_p, 2]);
        if (count($res) == 0) return '';
        $fecha = $res[0]->fecha ." ". $res[0]->time;
        $res = collect($res)->where('FechaCreacion','<',$fecha);
        $text = '';
        foreach ($res as $key => $value) {
            if ($value->Resultado != '') {
                $text .= "($value->Resultado) ";
            }
        }
        return $text;
    }
    /**
     * Scope a query que solo incluye pruebas plantilla.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePlantilla($query)
    {
        return $query->where('EsPlantilla', '=', true);
    }

    public function scopeOrdered($query)
    {
        if ($this->orderBy) {
            return $query->orderBy($this->orderBy, $this->orderDirection);
        }

        return $query;
    }

    public function scopeGetOrdered($query)
    {
        return $this->scopeOrdered($query)->get();
    }

    public function scopeParamRefDet($query)
    {
        return $query->select('IdPrueba', 'clave_p', 'val_ref_det', 'tiene_val_ref_det','Descripcion','Medida');
    }

    public function scopeGetParamRefDet($query)
    {
        return $this->scopeParamRefDet($query)->get();
    }

    public static function FormatearValorReferencial($prueba)
    {
        $tipValRef = $prueba->TipoValorReferencial;
        $valRef = "";
        switch ($tipValRef) {
            case "rango":
                $valRef = $prueba->MinimoValorReferencial . " A " . $prueba->MaximoValorReferencial;
                return $valRef;
                break;
            case "menorQue":
                $valRef = "< " . $prueba->MaximoValorReferencial;
                return $valRef;
                break;
            case "mayorQue":
                $valRef = $prueba->MaximoValorReferencial . " <";
                return $valRef;
                break;
            default:
                return "";

                break;
        }
    }
    public function valorReferencialFormateado()
    {
        $tipValRef = $this->TipoValorReferencial;
        //dd($this->toArray());
        $valRef = "";
        if ($this->TieneValorReferencial) {
            $valRef = $this->switchInputFormt($tipValRef, $this->MinimoValorReferencial, $this->MaximoValorReferencial);
        }
        if ($this->parentvalrefdet) {
            if ($this->parentvalrefdet->tiene_val_ref_det) {
                $valrefDet = $this->parentvalrefdet->val_ref_det;
                foreach ($valrefDet as $key => $valdet) {
                    $valRef .= $valdet["id"] . ": " . $this->switchInputFormt($valdet["tipo"], $valdet["min"], $valdet["max"]) . ", ";
                }
            }
        }
        return $valRef;
    }
    private function switchInputFormt($tipValRef, $min, $max)
    {
        $valRef = "";
        switch ($tipValRef) {
            case "rango":
                $valRef = $min . " A " . $max;
                return $valRef;
                break;
            case "menorQue":
                $valRef = "< " . $max;
                return $valRef;
                break;
            case "mayorQue":
                $valRef = $min . " <";
                return $valRef;
                break;
            default:
                return "";

                break;
        }
    }
    public static function CheckResultado($prueba)
    {
        $color = "black--text";
        $tipValRef = $prueba->TipoValorReferencial;
        $tipCampo = $prueba->TipoCampo;
        $result = $prueba->Resultado;
        $min = $prueba->MinimoValorReferencial;
        $max = $prueba->MaximoValorReferencial;
        if ($tipCampo === "number" && strlen($result) > 0) {
            switch ($tipValRef) {
                case "rango":
                    if ($result < $min) {
                        $color = "indigo--text";
                    }
                    if ($result > $max) {
                        $color = "red--text";
                    }
                    return $color;
                    break;
                case "menorQue":
                    if ($result > $max) {
                        $color = "red--text";
                    }
                    return $color;
                    break;
                case "mayorQue":
                    if ($result < $min) {
                        $color = "red--text";
                    }
                    return $color;
                    break;

                default:
                    return "";

                    break;
            }
        }
    }
    public function validarResultado($paciente)
    {

        $clss = "black--text";
        $tieneValRef = $this->TieneValorReferencial;
        $tipValRef = $this->TipoValorReferencial;
        $tipCampo = $this->TipoCampo;
        $result = $this->Resultado;
        $min = $this->MinimoValorReferencial;
        $max = $this->MaximoValorReferencial;
        $tienevalRefDet = $this->tiene_val_ref_det;
        $valRefDet = [];
        if ($this->parentvalrefdet) {
            $valRefDet = $this->parentvalrefdet->val_ref_det;
        }
        if ($tieneValRef) {
            if ($result) {
                if ($tipCampo === "number" && strlen($result) > 0) {
                    $clss = $this->switchValidarRes($tipValRef, $result, $min, $max);
                }
            }
        }
        if ($tienevalRefDet) {
            if ($this->checkParentRef()) {
                if ($result) {
                    if ($tipCampo === "number" && strlen($result) > 0) {
                        if (isset($paciente->categoria)) {
                            foreach ($valRefDet as $key => $element) {
                                if ($element["id"] === $paciente->categoria) {
                                    $clss = $this->switchValidarRes(
                                        $element["tipo"],
                                        $result,
                                        $element["min"],
                                        $element["max"]
                                    );
                                    break;
                                }
                                if ($element["id"] === $paciente->sexo) {
                                    $clss = $this->switchValidarRes(
                                        $element["tipo"],
                                        $result,
                                        $element["min"],
                                        $element["max"]
                                    );
                                    break;
                                }
                            }
                        }
                    }
                }
            }
        }
        return $clss;
    }
    private function switchValidarRes($tipValRef, $result, $min, $max)
    {
        $clss = "black--text";
        switch ($tipValRef) {
            case "rango":
                if ($result < $min) {
                    $clss = "indigo--text";
                }
                if ($result > $max) {
                    $clss = "red--text";
                }
                break;
            case "menorQue":
                if ($result >= $max) {
                    $clss = "red--text";
                }
                break;
            case "mayorQue":
                if ($result <= $min) {
                    $clss = "indigo--text";
                }
                break;

            default:
                return "";

                break;
        }
        return $clss;
    }
    private function checkParentRef()
    {
        $_state = false;
        if ($this->parentvalrefdet) {
            if ($this->parentvalrefdet->val_ref_det) {
                $_state = true;
            }
        }
        return $_state;
    }


    /**
     * Los examenes a los que pertenece item
     */
    public function examenPlantillas()
    {
        return $this->belongsToMany('App\Models\ExamenPlantilla', 'ExamenItemPlantilla', 'IdItemPlantilla', 'IdExamenPlantilla');
    }


    public function parent()
    {
        return $this->belongsTo('App\Models\Prueba', 'clave_p', 'IdPrueba');
    }

    public function parentvalrefdet()
    {
        return $this->belongsTo('App\Models\Prueba', 'clave_p', 'IdPrueba')->ParamRefDet();
    }
}
