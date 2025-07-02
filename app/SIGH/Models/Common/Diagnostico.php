<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\SIGH\Models\Maestra\Edad;
use Modules\Common\Models\TipoDiagnostico;
use Modules\His\Models\ActividadHis;
use Modules\His\Models\HisTipoActividad;

class Diagnostico extends ModelSIGH {

    protected $table = 'SIGH.dbo.Diagnosticos';

    protected $primaryKey = 'IdDiagnostico';

    protected $fillable = [
        'CodigoCIE2004',
        'Descripcion',
        'IdCapitulo',
        'IdGrupo',
        'IdCategoria',
        'CodigoExportacion',
        'CodigoCIE9',
        'CodigoCIE10',
        'Gestacion',
        'Morbilidad',
        'Intrahospitalario',
        'Restriccion',
        'EdadMaxDias',
        'EdadMinDias',
        'IdTipoSexo',
        'ClaseDxHIS',
        'DescripcionMINSA',
        'codigoCIEsinPto',
        'FechaInicioVigencia',
        'EsActivo',

        // new
        'CodigoSis',
        'Validado',
        'ValidadoEdad',
        'CodigoSinPto',
        'IdTipoActividad',
        'PerCapita',
        'CodigoHis',
    ];

    protected $casts = [
        'IdCapitulo' => 'integer',
        'IdGrupo' => 'integer',
        'IdCategoria' => 'integer',
        'IdTipoSexo' => 'integer',
        'FechaInicioVigencia' => 'datetime',
        'EsActivo' => 'boolean',
        'Validado' => 'boolean',

        'Gestacion' => 'boolean',
        'Morbilidad' => 'boolean',
        'Intrahospitalario' => 'boolean',
        'Restriccion' => 'boolean',
        'IdTipoActividad' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->OrderBy('Descripcion')->get()->transform(function ($item) {
            return [
                'value' => $item->IdDiagnostico,
                'text' => $item->Descripcion,
                'CodigoCIE10'  => $item->CodigoCIE10,
                'text2'  => $item->CodigoCIE10.' - '.$item->Descripcion,
            ];
        });
    }

    public function getCodigoNombreAttribute()
    {
        return trim($this->CodigoCIE10).' - '.$this->Descripcion;
    }

    public function getCodigoAttribute()
    {
        return trim($this->CodigoCIE10);
    }

    public function tipoActividad()
    {
        return $this->belongsTo(HisTipoActividad::class, 'IdTipoActividad', 'Id')->withDefault();
    }

    public function actividadHis()
    {
        return $this->hasOne(ActividadHis::class, 'Codigo', 'CodigoHis');
    }

    public function validarSexoYEdad($IdTipoSexo, $IdTipoEdad, $Edad)
    {
        $errors = null;
        $edadEnDias = Edad::convertToDays($IdTipoEdad, $Edad);
        // dd([
        //     'IdTipoSexo' => $IdTipoSexo,
        //     'IdTipoEdad' => $IdTipoEdad,
        //     'edadEnDias' => $edadEnDias,
        //     '_EdadMinDias' => $this->EdadMinDias,
        //     '_EdadMaxDias' => $this->EdadMaxDias,
        //     '_IdTipoSexo' => $this->IdTipoSexo,
        // ]);

        if($this->EdadMinDias && $edadEnDias < $this->EdadMinDias) {
            $errors[] = "La edad(-) del paciente no aplica en este diagnostico";
        }
        if($this->EdadMaxDias && $edadEnDias > $this->EdadMaxDias) {
            $errors[] = "La edad(+) del paciente no aplica en este diagnostico";
        }
        if($this->IdTipoSexo && $IdTipoSexo != $this->IdTipoSexo) {
            $errors[] = "El Sexo del paciente no aplica en este diagnostico";
        }

        return $errors;
    }


    public function validarEdad($IdTipoEdad, $Edad)
    {
        $errors = null;
        $edadEnDias = Edad::convertToDays($IdTipoEdad, $Edad);

        if($this->EdadMinDias && $edadEnDias < $this->EdadMinDias) {
            $errors[] = "La edad(-) del paciente no aplica en este diagnostico";
        }
        if($this->EdadMaxDias && $edadEnDias > $this->EdadMaxDias) {
            $errors[] = "La edad(+) del paciente no aplica en este diagnostico";
        }

        return $errors;
    }

    public function validarSexo($IdTipoSexo)
    {
        $errors = null;

        if($this->IdTipoSexo && $IdTipoSexo != $this->IdTipoSexo) {
            $errors[] = "El Sexo del paciente no aplica en este diagnostico";
        }

        return $errors;
    }

    public function saveData($request)
    {
        $this->CodigoCIE2004 = $request->CodigoCIE10;
        $this->Descripcion = $request->Descripcion;
        $this->IdCapitulo = $request->IdCapitulo;
        $this->IdGrupo = $request->IdGrupo;
        $this->IdCategoria = $request->IdCategoria;
        $this->CodigoExportacion = $request->CodigoExportacion;
        $this->CodigoCIE9 = $request->CodigoCIE9;
        $this->CodigoCIE10 = $request->CodigoCIE10;
        $this->Gestacion = $request->Gestacion;
        $this->Morbilidad = $request->Morbilidad;
        $this->Intrahospitalario = $request->Intrahospitalario;
        $this->Restriccion = $request->Restriccion;
        $this->EdadMaxDias = $request->EdadMaxDias;
        $this->EdadMinDias = $request->EdadMinDias;
        $this->IdTipoSexo = $request->IdTipoSexo;
        $this->ClaseDxHIS = $request->ClaseDxHIS;
        $this->DescripcionMINSA = $request->DescripcionMINSA;
        $this->codigoCIEsinPto = $request->codigoCIEsinPto;
        $this->FechaInicioVigencia = $request->FechaInicioVigencia;
        $this->EsActivo = $request->EsActivo;
        $this->CodigoSis = $request->CodigoSis;
        $this->Validado = $request->Validado;
        $this->IdTipoActividad = $request->IdTipoActividad;
        $this->PerCapita = $request->PerCapita;
        $this->CodigoHis = $request->CodigoHis;
        $this->save();
        // dd('dx', $this->toArray());
        return $this;
    }
    public function deleteData()
    {
        $this->delete();
        return true;
    }
}
