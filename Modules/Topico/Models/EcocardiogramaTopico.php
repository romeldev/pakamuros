<?php

namespace Modules\Topico\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;

class EcocardiogramaTopico extends ModelSIGH
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'SIGH.dbo.TopicoEcocardiograma';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'IdEcocardiograma';

    // Desactivar las marcas de tiempo si no existen en la tabla
    public $timestamps = false;

    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [
        'IdAtencion',
        'Conclusiones',
        'Situs',
        'ConcordanciaAV',
        'ConcordanciaVA',
        'ComunicacionAO',
        'ArteriasCoronarias',
        'FechaRegistro',
        'IdUsuarioCrea',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdUsuarioCrea' => 'integer',
        'FechaRegistro' => 'datetime',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdEcocardiograma,
                'text'  => $item->IdAtencion
            ];
        });
    }

    public function saveData($request)
    {   
        // $this->IdEcocardiograma = $request->IdEcocardiograma;
        $this->IdAtencion = $request->IdAtencion;
        $this->Conclusiones = $request->Conclusiones;
        // Si el modelo no existe en DB (es nuevo)
        if (!$this->exists) {
            $this->FechaRegistro = now();
            $this->IdUsuarioCrea = auth()->id();
        }
        $this->Situs = $request->Situs;
        $this->ConcordanciaAV = $request->ConcordanciaAV;
        $this->ConcordanciaVA = $request->ConcordanciaVA;
        $this->ComunicacionAO = $request->ComunicacionAO;
        $this->ArteriasCoronarias = $request->ArteriasCoronarias;

        $this->save();
        return $this; 
    }

    public function deleteData()
    {
        return $this->delete();
        return true;
    }

    public function atencionEco()
    {                                                   //actual            pk de la otra tabla
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }

    public function usuario()
    {                                                   //actual            pk de la otra tabla
        return $this->belongsTo(Empleado::class, 'IdUsuarioCrea', 'IdEmpleado');
    }
    public function partesCorazon() 
    {
        return $this->hasMany(EcocardiogramaPartes::class, 'IdEcocardiograma', 'IdEcocardiograma');
    }
}