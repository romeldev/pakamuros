<?php

namespace Modules\Emergencia\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Medico;

class InterconsultaRespuesta extends ModelBase {

    protected $table = "interconsulta_respuestas";

    protected $primaryKey = 'IdInterconsultaRespuesta';

    public $timestamps = false;

    protected $fillable = [
        'IdInterconsulta',
        'Fecha',
        'Hallazgos',
        'Sugerencias',
        'IdMedico',
        'IdTipoInterconsulta',
    ];

    protected $casts = [
        'IdInterconsulta' => 'integer',
        'IdTipoInterconsulta' => 'integer',
        'IdMedico' => 'integer',
        'Fecha' => 'datetime',
    ];

    public function interconsulta()
    {
        return $this->belongsTo(Interconsulta::class, 'IdInterconsulta', 'IdInterconsulta')->withDefault();
    }

    public function medico()
    {
        return $this->belongsTo(Medico::class, 'IdMedico', 'IdMedico')->withDefault();
    }

    public function tipoInterconsulta()
    {
        return $this->belongsTo(IipoInterconsulta::class, 'IdTipoInterconsulta', 'IdTipoInterconsulta')->withDefault();
    }

    public function interconsultaDiagnosticos()
    {
        return $this->hasMany(InterconsultaDiagnostico::class, 'IdInterconsulta', 'IdInterconsulta');
    }

    public function saveData($request)
    {
        $isNew = $this->IdInterconsulta == null;

        if($isNew){
            $this->Estado = Interconsulta::ESTADO_SOLICITADO;
            $this->FechaS = now();
        }
        $this->IdAtencion = $request->IdAtencion;
        $this->IdServicioS = $request->IdServicioS;
        $this->IdPaciente = $request->IdPaciente;
        $this->IdEspecialidadS = $request->IdEspecialidadS;
        $this->IdMedicoS = $request->IdMedicoS;
        $this->IdEspecialidadR = $request->IdEspecialidadR;
        $this->IdInterconsultaMotivo = $request->IdInterconsultaMotivo;
        $this->ResumenS = $request->ResumenS;
        $this->save();
        // dd('interconsulta', $this->toArray());

        !$isNew==false && $this->interconsultaDiagnosticos()->delete();

        $this->saveInterconsultaDiagnosticos($request->diagnosticos);

        // dd('interconsulta', $this->load('interconsultaDiagnosticos')->toArray());

        return $this;
    }

    public function saveInterconsultaDiagnosticos($diagnosticos)
    {
        $interconsultaDiagnosticos = collect($diagnosticos)->map(function($row){
            return new InterconsultaDiagnostico([
                'IdDiagnostico' => $row['IdDiagnostico'],
                'IdSubclasificacionDx' => $row['IdSubclasificacionDx'],
            ]);
        });

        $this->interconsultaDiagnosticos()->saveMany($interconsultaDiagnosticos);
        // dd($interconsultaDiagnosticos->toArray());
        return $interconsultaDiagnosticos;
    }

    public function saveRespuesta($request)
    {
        $this->Estado = $request->Estado;
        $this->MotivoRespuesta = $request->MotivoRespuesta;
        $this->FechaRespuesta = now();
        $this->save();
        return $this;
    }

    public function saveConsulta($request)
    {
        $this->Consulta = $request->Consulta;
        $this->save();
        return $this;
    }

    public function deleteData()
    {
        $this->interconsultaDiagnosticos()->delete();
        $this->delete();
    }
}
