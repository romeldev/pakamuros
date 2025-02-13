<?php

namespace Modules\Laboratorio\Models\v1;

use App\Models\ModelBase;

class Prueba extends ModelBase
{

    protected $table = 'Pruebas';
    protected $primaryKey = 'IdPrueba';
    public $timestamps = false;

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
        'ClaveInterfazado',
        'CodigoInterno',
        'IdPlantilla',
        'FechaCreacion',
        'Resultado',
    ];

    protected $casts = [
        'DatosCombo' => 'array',
        'TieneValorReferencial' => 'boolean',
        'EsPlantilla' => 'boolean',
        'MinimoValorReferencial' => 'double',
        'MaximoValorReferencial' => 'double',
        'tiene_val_ref_det' => 'boolean',
        'val_ref_det' => 'array',
        'FechaCreacion' => 'datetime',
    ];

    public function plantilla()
    {
        return $this->belongsTo(PruebaPlantilla::class, 'IdPlantilla');
    }

    public function examen()
    {
        return $this->belongsTo(Examen::class, 'IdExamen');
    }

    public function parentvalrefdet()
    {
        return $this->belongsTo(PruebaPlantilla::class, 'IdPlantilla');
    }

    private function checkParentRef()
    {
        if ($this->plantilla && count($this->plantilla->ValRefDet) > 0) return true;
        return false;
    }

    public function getResultadoAttribute($value)
    {
        return $value ? trim($value) : null;
    }

    protected $appends = ['valor_referencia', 'color_resultado'];

    public function getValorReferenciaAttribute()
    {
        return $this->valorReferencialFormateado();
    }

    public function getColorResultadoAttribute()
    {
        return $this->validarResultado($this->paciente ?? null);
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
        if ($this->plantilla) {
            $valRefDet = $this->plantilla->ValRefDet;
        }
        if (trim($result) === "" || !($tieneValRef || $tienevalRefDet) || $tipCampo !== 'number') return $clss;
        $clss = $this->switchValidarRes($tipValRef, $result, $min, $max);

        if ($tienevalRefDet && $this->checkParentRef()) {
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
        return $clss;
    }

    public function switchValidarRes($tipValRef, $result, $min, $max) // cambie private por public 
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

    public function valorReferencialFormateado()
    {
        $tipValRef = $this->TipoValorReferencial;
        $valRef = "";
        if ($this->TieneValorReferencial) {
            $valRef = $this->switchInputFormt($tipValRef, $this->MinimoValorReferencial, $this->MaximoValorReferencial);
        }
        if ($this->plantilla && $this->plantilla->TieneValRefDet) {
            $valrefDet = $this->plantilla->ValRefDet;
            foreach ($valrefDet as $key => $valdet) {
                $valRef .= $valdet["id"] . ": " . $this->switchInputFormt($valdet["tipo"], $valdet["min"], $valdet["max"]) . ", ";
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
}
