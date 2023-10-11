<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\SIGH\Models\Maestra\Edad;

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
        'CorreccionHis',

        // new
        'CodigoSis',
        'Validado',
    ];

    protected $casts = [
        'IdCapitulo' => 'integer',
        'IdGrupo' => 'integer',
        'IdCategoria' => 'integer',
        'IdTipoSexo' => 'integer',
        'FechaInicioVigencia' => 'datetime',
        'EsActivo' => 'boolean',
        'CorreccionHis' => 'array',
        'Validado' => 'boolean',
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

    // public function getCodigoSisAttribute()
    // {
    //     // switch (trim($this->codigoCIEsinPto)){
    //     //     case 'E669':
    //     //         return 'E6690';
    //     //     case 'J128':
    //     //         return 'J1289';
    //     //     case 'P0711':
    //     //         return 'P0711';
    //     //     case 'P0712':
    //     //         return 'P0712';
    //     //     case 'R652':
    //     //         return 'R6521';
    //     //     default:
    //     //         return substr($this->codigoCIEsinPto, 0, 4);
    //     // }

    //     $cod = $this->Codigo;
    //     $cod = str_replace('.', '', $cod);
    //     $cod = substr($cod, 0, 4);
    //     return $cod;
    // }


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
}
