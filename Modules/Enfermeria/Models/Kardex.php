<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\TipoFinanciamiento;
use App\SIGH\Models\Maestra\Edad;
use App\SIGH\Models\Maestra\FuenteFinanciamiento;

class Kardex extends ModelBase
{

    use \Awobaz\Compoships\Compoships;
    protected $table = 'EnfKardex';
    protected $primaryKey = 'IdKardex';
    public $timestamps = false;

    protected $fillable = [
        'IdAtencion',
        'IdEmpleado',
        'IdServicio',
        'Secuencia',
        'Piso',
        'Edad',
        'IdTipoEdad',
        'Peso',
        'IdFuenteFinanciamiento',
        'IdTipoFinanciamiento',
        'CodigoAsegurado',
        'DiagnosticosEnf',
        'IdGradoDependencia',
        'Alergias',
        'FechaRegistro',
        'FechaApertura',
        'FechaCierre',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdEmpleado' => 'integer',
        'IdServicio' => 'integer',
        'Secuencia' => 'integer',
        'Edad' => 'integer',
        'IdTipoEdad' => 'integer',
        'Peso' => 'float',
        'IdFuenteFinanciamiento' => 'integer',
        'IdTipoFinanciamiento' => 'integer',
        'IdGradoDependencia' => 'integer',
        'FechaRegistro' => 'datetime',
        'FechaApertura' => 'datetime',
        'FechaCierre' => 'datetime',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'IdEmpleado', 'IdEmpleado');
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'IdServicio', 'IdServicio');
    }

    public function tipoFinanciamiento()
    {
        return $this->belongsTo(TipoFinanciamiento::class, 'IdTipoFinanciamiento')->withDefault();
    }

    public function fuenteFinanciamiento()
    {
        return $this->belongsTo(FuenteFinanciamiento::class, 'IdFuenteFinanciamiento')->withDefault();
    }

    public function tipoEdad()
    {
        return $this->belongsTo(Edad::class, 'IdTipoEdad')->withDefault();
    }

    public function gradoDependencia()
    {
        return $this->belongsTo(GradoDependencia::class, 'IdGradoDependencia')->withDefault();
    }

    public function seguimientos()
    {
        return $this->hasMany(KardexSeguimiento::class, 'IdKardex', 'IdKardex');
    }

    public function estancia()
    {
        return $this->belongsTo(Estancia::class, ['IdAtencion', 'Secuencia'], ['IdAtencion', 'Secuencia']);
    }

    public function diagnosticos()
    {
        return $this->belongsToMany(Diagnostico::class, 'SISJAEN.dbo.EnfKardexDiagnosticos', 'IdKardex', 'IdDiagnostico');
    }

    public function soluciones()
    {
        return $this->hasMany(KardexSolucion::class, 'IdKardex');
    }

    public function medicamentos()
    {
        return $this->hasMany(KardexMedicamento::class, 'IdKardex');
    }

    public function intervenciones(){
        return $this->hasMany(KardexIntervencion::class, 'IdKardex');
    }

    public function getDiagnosticosEnfAttribute($value)
    {
        if (is_null($value)) return [''];
        return json_decode($value);
    }

    public function setDiagnosticosEnfAttribute($value)
    {
        if (is_null($value)) {
            $this->attributes['DiagnosticosEnf'] = [''];
            return;
        } else {
            $this->attributes['DiagnosticosEnf'] = json_encode($value);
        }
    }

    public function saveData($data)
    {
        $exits = isset($this->IdKardex);
        $this->IdAtencion   = $data['IdAtencion'];
        $this->IdEmpleado   = $data['IdEmpleado'];
        $this->IdServicio   = $data['IdServicio'];
        $this->Secuencia    = $data['Secuencia'];
        $this->Piso         = $data['Piso'];
        if (!$exits) {
            $this->Edad                     = $this->atencion->Edad;
            $this->IdTipoEdad               = $this->atencion->IdTipoEdad;
            $this->Peso                     = $this->atencion->atencionCe->TriajePeso;
            $this->IdFuenteFinanciamiento   = $this->atencion->idFuenteFinanciamiento;
            $this->IdTipoFinanciamiento     = $this->atencion->IdFormaPago;
            $this->CodigoAsegurado          = $this->atencion->DatosAdicionales->SisFiliacion->CodigoAsegurado;
        }
        $this->DiagnosticosEnf     = $data['DiagnosticosEnf'] ?? [''];
        $this->IdGradoDependencia  = $data['IdGradoDependencia'] ?? null;
        $this->Alergias            = $data['Alergias'] ?? null;
        $this->FechaApertura       = $data['FechaApertura'];
        $this->FechaCierre         = $data['FechaCierre'];
        $this->save();

        $diagnosticos = $data['Diagnosticos'] ?? [];
        $diagnosticos = collect($diagnosticos)->map(function ($item) {
            return $item['IdDiagnostico'];
        });
        $this->diagnosticos()->sync($diagnosticos);

        $json = $exits ?  json_encode($this->getChanges()) : $this->toJson();
        $accion = $exits ? 'ACTUALIZO' : 'REGISTRO';
        auditStore($this, $accion, null, $json);
        return $this;
    }

    public function saveMedicamentos($data)
    {
        //detalles
        $medicamentos = collect($data['Medicamentos']);
        //eliminados
        $insumosActuales = $this->medicamentos->pluck('IdMedicamento');
        $insumosEliminar = $insumosActuales->diff($medicamentos->pluck('IdMedicamento'));
        KardexMedicamento::whereIn('IdMedicamento', $insumosEliminar)->delete();
        //guardar o actualizar
        $medicamentos = $medicamentos->map(function ($insumo) {
            $item = isset($insumo['IdMedicamento']) ? KardexMedicamento::find($insumo['IdMedicamento']) : new KardexMedicamento();
            $insumo['IdKardex'] = $this->IdKardex;
            return $item->saveData($insumo);
        });

        return $medicamentos;
    }

    public function deleteData()
    {
        $json = $this->toJson();
        $this->delete();
        auditStore($this, 'ELIMINO', null, $json);
        return true;
    }
}
