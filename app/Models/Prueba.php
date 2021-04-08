<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
        'val_ref_det'
    ];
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
        $valRef = "";
        switch ($tipValRef) {
            case "rango":
                $valRef = $this->MinimoValorReferencial . " A " . $this->MaximoValorReferencial;
                return $valRef;
                break;
            case "menorQue":
                $valRef = "< " . $this->MaximoValorReferencial;
                return $valRef;
                break;
            case "mayorQue":
                $valRef = $this->MaximoValorReferencial . " <";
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
                    break;

                default:
                    return "";

                    break;
            }
        }
    }
    public function validarResultado()
    {
        $color = "black--text";
        $tipValRef = $this->TipoValorReferencial;
        $tipCampo = $this->TipoCampo;
        $result = $this->Resultado;
        $min = $this->MinimoValorReferencial;
        $max = $this->MaximoValorReferencial;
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
                    break;

                default:
                    return "";

                    break;
            }
        }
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
        return $query->select('IdPrueba', 'clave_p', 'val_ref_det');
    }

    public function scopeGetParamRefDet($query)
    {
        return $this->scopeParamRefDet($query)->get();
    }
}
