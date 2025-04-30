<?php
namespace Modules\Common\Models;

use App\Models\ModelSIGH;

class Rol extends ModelSIGH {

    protected $table = "Roles";

    protected $primaryKey = 'IdRol';

    public $timestamps = false;

    const ADMIN = 1;

    protected $fillable = [
        'Nombre',
        'Estado',
    ];

    protected $casts = [
        'Estado' => 'boolean',
    ];

    protected $appends  = [];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdRol,
                'text'  => $item->Nombre
            ];
        });
    } 

    // tiene una relacion de muchos barItems a travez de la tabla RoleItems
    public function barItems()
    {
        return $this->belongsToMany(BarItem::class, 'RolesItems', 'IdRol', 'IdListItem', 'IdRol', 'IdListItem')
        ->withPivot([
            'Agregar',
            'Modificar',
            'Consultar',
            'Eliminar',
        ])
        ;
    }
    public function empleados()
    {
        return $this->belongsToMany(Empleado::class, 'UsuariosRoles', 'IdRol', 'IdEmpleado', 'IdRol', 'IdEmpleado');
    }
    public function permisos()
    {
        return $this->belongsToMany(Permiso::class, 'RolesPermisos', 'idRol', 'IdPermiso', 'IdRol', 'IdPermiso')
        ;
    }

    public function reportes()
    {
        return $this->belongsToMany(BarReporte::class, 'RolesReportes', 'idRol', 'IdReporte', 'IdRol', 'idReporte')
        ->withPivot([
            'TieneAcceso',
        ])
        ;
    }

    public function saveData($request)
    {
        $this->Nombre = $request->Nombre;
        $this->Estado = $request->Estado;
        $this->save();

        $this->saveModulos($request->Modulos);
        $this->savePermisos($request->Permisos);
        $this->saveReportes($request->Reportes);
        return $this;
    }

    public function saveModulos($data)
    {
        $data = collect($data)->mapWithKeys(function($row){
            return [
                $row['IdListItem'] => [
                    'Agregar' => $row['Agregar'],
                    'Modificar' => $row['Modificar'],
                    'Consultar' => $row['Consultar'],
                    'Eliminar' => $row['Eliminar'],
                ]
            ];
        })->toArray();
        $this->BarItems()->sync($data);
    }

    public function savePermisos($data)
    {
        $data = collect($data)->pluck('IdPermiso')->toArray();
        $this->Permisos()->sync($data);
    }

    public function saveReportes($data)
    {
        $data = collect($data)->mapWithKeys(function($row){
            return [
                $row['IdReporte'] => [
                    'TieneAcceso' => true,
                ]
            ];
        })->toArray();
        $this->Reportes()->sync($data);
    }

    public function deleteData()
    {
        $this->barItems()->detach();
        $this->permisos()->detach();
        $this->reportes()->detach();
        $this->delete();
        return true;
    }
}
