<?php

namespace App\SIGH\SIGHModels\Common;

use App\SIGH\SIGHCommon\Departamento;
use App\SIGH\SIGHCommon\ModelSIGH;

class Ubigeo extends ModelSIGH {

    public static function generate()
    {
        $departamentos = Departamento::with('provincias.distritos')->get();

        $data = $departamentos->mapWithKeys(function($departamento) {
            return  [ $departamento->IdDepartamento => [
                'id' => $departamento->IdDepartamento,
                'name' => $departamento->Nombre,

                'provincias' => $departamento->provincias->mapWithKeys(function($provincia) {
                    return  [$provincia->IdProvincia => [
                        'id' => $provincia->IdProvincia,
                        'name' => $provincia->Nombre,

                        'distritos' => $provincia->distritos->mapWithKeys(function($distrito) {
                            return  [$distrito->IdDistrito => [
                                'id' => $distrito->IdDistrito,
                                'name' => $distrito->Nombre,
                            ]];
                        })->toArray(),

                    ]];
                })->toArray(),

            ]];
        })->toArray();

        // echo json_encode($data);
        return $data;
    }

    public static function generateWithCP()
    {
        $departamentos = Departamento::with('provincias.distritos.centrosPoblados')->get();

        $data = $departamentos->mapWithKeys(function($departamento) {
            return  [ $departamento->IdDepartamento => [
                'id' => $departamento->IdDepartamento,
                'name' => $departamento->Nombre,

                'provincias' => $departamento->provincias->mapWithKeys(function($provincia) {
                    return  [$provincia->IdProvincia => [
                        'id' => $provincia->IdProvincia,
                        'name' => $provincia->Nombre,

                        'distritos' => $provincia->distritos->mapWithKeys(function($distrito) {
                            return  [$distrito->IdDistrito => [
                                'id' => $distrito->IdDistrito,
                                'name' => $distrito->Nombre,

                                'centrosPoblados' => $distrito->centrosPoblados->mapWithKeys(function($centroPoblado) {
                                    return  [$centroPoblado->IdCentroPoblado => [
                                        'id' => $centroPoblado->IdCentroPoblado,
                                        'name' => $centroPoblado->Nombre,
                                    ]];
                                })->toArray(),
                            ]];
                        })->toArray(),

                    ]];
                })->toArray(),

            ]];
        })->toArray();

        // echo json_encode($data);
        return $data;
    }
}
