<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Services\Procedure;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class TestController extends Controller
{
    
    public function index(Request $request)
    {
        // dd(Procedure::RetornaHoraServidorSQLserverFormatoGalenhos());
        $data = Procedure::DevuelveServiciosDelHospitalFiltro('(3) ORDER BY dbo.TiposServicio.Descripcion,dbo.Servicios.Nombre');
        dd($data);
        // $this->generateProcedures();
    }

    public function generateProcedures()
    {
        $procedures = $this->getProcedureList();
        foreach($procedures as $procedure)
        {
            $procedure->params = $this->getProcedureParams($procedure->name);

        }
        $this->generateProcedureFile($procedures);
    }

    public function generateProcedureFile($procedures)
    {
        $title = "Procedure";
        $conn = "sqlsrv_sigh";

        $script  = "<?php\n\n";
        $script .= "namespace App\Services;\n\n";
        $script .= "use Illuminate\Support\Facades\DB;\n\n";
        $script .= "class $title\n";
        $script .= "{\n";


        $script .= "\tpublic static function DB() {\n";
        $script .= "\t\treturn DB::connection('sqlsrv_sigh');\n";
        $script .= "\t}\n\n";

        foreach($procedures as $procedure)
        {
            $functionScript = $this->generateProcedureScript($procedure);
            $script .= $functionScript;
            $script .= "\n\n";
        }
        $script .= "}\n";

        $filepath = base_path('app\\Services\\'.$title.'.php');
        $file = fopen($filepath, "w") or die("Unable to open file!");
        fwrite($file, $script);
        fclose($file);
        dd('generated!');
    }

    public function generateProcedureScript($procedure)
    {
        $procedureName = $procedure->name;

        $params = [];
        foreach($procedure->params as $param)
        {
            $params[] = str_replace("@", "$", $param->name);
        }
        $paramsStr = implode(', ', $params);

        $script  = "\tpublic static function $procedureName($paramsStr) { \n";

        // $script .= "\t\t\$data = DB::connection('sqlsrv_sigh')->select(\"EXEC $procedureName $paramsStr\"); \n";

        $bindings = implode(",", str_split(str_repeat('?', count($procedure->params))));

        $script .= "\t\t\$data = self::DB()->select(\"EXEC $procedureName $bindings\", [$paramsStr]); \n";

        $script .= "\t\treturn \$data; \n";

        $script .= "\t}";

        return $script;
    }

    public function getProcedureList()
    {
        return \DB::connection('sqlsrv_sigh')->select("
            SELECT
                object_id, name, OBJECT_DEFINITION (object_id) as description
            FROM
                sys.objects 
            WHERE
                type='P'
        ");
    }

    public function getProcedureParams($procedureName)
    {
        return DB::connection('sqlsrv_sigh')->select("
            SELECT
                PARAMETER_NAME as name,
                DATA_TYPE,
                ORDINAL_POSITION,
                PARAMETER_MODE
            FROM
                INFORMATION_SCHEMA.PARAMETERS
            WHERE
                SPECIFIC_NAME=?
            AND
                PARAMETER_MODE='IN'
            ORDER BY
                ORDINAL_POSITION ASC
        ", [$procedureName]);
    }

}
