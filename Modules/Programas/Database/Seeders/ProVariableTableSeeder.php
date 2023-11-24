<?php

namespace Modules\Programas\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Programas\Models\Variable;

class ProVariableTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $data = $this->data();
        DB::unprepared('SET IDENTITY_INSERT '.Variable::tableName().' ON');
        foreach($data as $row)
        {
            Variable::updateOrCreate(
                [ 'IdVariable' => $row['IdVariable'] ],
                $row
            );
        }
        DB::unprepared('SET IDENTITY_INSERT '.Variable::tableName().' OFF');
    }

    public function data()
    {
        return [
            [ 'IdVariable' => 1, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'Numero' ],
            [ 'IdVariable' => 2, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'FechaControl' ],
            [ 'IdVariable' => 3, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'EgSem' ],
            [ 'IdVariable' => 4, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'EgDia' ],
            [ 'IdVariable' => 5, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'PesoMadre' ],
            [ 'IdVariable' => 6, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'Temperatura' ],
            [ 'IdVariable' => 7, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'PresionArterial' ],
            [ 'IdVariable' => 8, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'PulsoMaterno' ],
            [ 'IdVariable' => 9, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'AlturaUterina' ],
            [ 'IdVariable' => 10, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'Situacion' ],
            [ 'IdVariable' => 11, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'Prestacion' ],
            [ 'IdVariable' => 12, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'Posicion' ],
            [ 'IdVariable' => 13, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'Fcf' ],
            [ 'IdVariable' => 14, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'MovFetal' ],
            [ 'IdVariable' => 15, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'ProteinuriaCualitativa' ],
            [ 'IdVariable' => 16, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'Edema' ],
            [ 'IdVariable' => 17, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'RefrejoOsteotendinoso' ],
            [ 'IdVariable' => 18, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'ExamenPezon' ],
            [ 'IdVariable' => 19, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'IndicFierroAcFolico' ],
            [ 'IdVariable' => 20, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'ConsumoFe' ],
            [ 'IdVariable' => 21, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'IndicCalcio' ],
            [ 'IdVariable' => 22, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'IndicAcFolico' ],
            [ 'IdVariable' => 23, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'OrientConsej' ],
            [ 'IdVariable' => 24, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'Psicoprofilaxis' ],
            [ 'IdVariable' => 25, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'EgEcoControl' ],
            [ 'IdVariable' => 26, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'PerfilBiofisico' ],
            [ 'IdVariable' => 27, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'FechaCita' ],
            [ 'IdVariable' => 28, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'VisitaDomiciliaria' ],
            [ 'IdVariable' => 29, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'PlanParto' ],
            [ 'IdVariable' => 30, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'Acompaniante' ],
            [ 'IdVariable' => 31, 'IdPrograma' => 1, 'Grupo' => 'Control', 'Nombre' => 'Observaciones' ],
        ];
    }
}
