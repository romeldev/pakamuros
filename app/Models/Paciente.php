<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Paciente extends Model
{
    const nElementosPagina = 10;
    const adulto = 17;
    const niño = 0;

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

    protected $table = 'Pacientes';

    /**
     * PrimaryKey asociada con la tabla.
     *
     * @var string
     */

    protected $primaryKey = 'IdPaciente';

    /**
     * Nombre de conexion del modelo.
     *
     * @var string
     */
    protected $connection = 'sqlsrv_sigh';

    public static function parametros($id)
    {
        if ($id != 0) {
            $calEdad = "FLOOR((CAST (GetDate() AS INTEGER) - CAST(FechaNacimiento AS INTEGER)) / 365.25)";
            $paciente = Paciente::select(
                'Pacientes.IdPaciente as id',
                DB::raw("case IdTipoSexo when 1 then 'hombre' else 'mujer' END AS sexo"),
                'FechaNacimiento as fechNac',
                DB::raw("$calEdad AS edad"),
                DB::raw("case when ($calEdad) > " . self::adulto . " then 'adulto' when ($calEdad) > " . self::niño . " then 'niño' Else 'neonato' END AS categoria"),
                DB::raw("ApellidoPaterno + ' ' + ApellidoMaterno + ' ' + COALESCE(PrimerNombre,'')+ ' '
         + COALESCE(SegundoNombre,'')+ ' ' + COALESCE(TercerNombre,'') AS nombre")
            )->join(DB::Raw("SISJAEN.dbo.OrdenesLaboratorio as ol"), "Pacientes.IdPaciente", "=", DB::Raw("oL.IdPaciente"))
                ->where('ol.IdOrdenLaboratorio', $id)->first();

            if ($paciente == NULL) {
                $temp = OrdenLaboratorio::select('Sexo', 'ApellidosNombres')->where('IdOrdenLaboratorio', $id)->firstOrFail();
                $paciente = ['id' => 0, 'sexo' => $temp->Sexo, 'edad' => 0, 'fechNac' => 0, 'categoria' => 'INDEFINIDO', 'nombre' => $temp->ApellidosNombres];
            }
        }
        return $paciente;
    }
}
