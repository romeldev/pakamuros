<?php


namespace App\Classes;


use PHPJasper\PHPJasper;

class JasperHelper
{
    protected PHPJasper $jasper;

    /**
     * JasperHelper constructor.
     */
    public function __construct()
    {
        $this->jasper = new PHPJasper();
    }

    /**
     * Retorna la cadena de conexion SIGH para usarla con PHPJasper
     * @return array
     */
    private static function getDBConnectionForJasper(): array
    {
        $dbConnection = (config('database.connections'))["sqlsrv_sigh"];
        $jdbc_url = "jdbc:sqlserver://{$dbConnection["host"]}:{$dbConnection["port"]};databaseName={$dbConnection["database"]}";
        $arrayConnection = [
            'driver' => "generic",
            'username' => $dbConnection["username"],
            'password' => $dbConnection["password"],
            'host' => $dbConnection["host"],
            'database' => $dbConnection["database"],
            'port' => $dbConnection["port"],
            'jdbc_driver' => 'com.microsoft.sqlserver.jdbc.SQLServerDriver',
            'jdbc_url' => $jdbc_url,
        ];
        return $arrayConnection;
    }

    /**
     * Compila el archivo jrxml a formato jasper
     * @param $templateName
     * @return bool
     * @throws \PHPJasper\Exception\ErrorCommandExecutable
     * @throws \PHPJasper\Exception\InvalidCommandExecutable
     * @throws \PHPJasper\Exception\InvalidInputFile
     * @throws \PHPJasper\Exception\InvalidResourceDirectory
     */
    public function compile($templateName) : bool
    {
        try
        {
            $input = resource_path() . "/jasper/templates/{$templateName}.jrxml";
            $this->jasper->compile($input)->execute();
            return true;
        }
        catch (\Exception $e)
        {
            throw $e;
        }
        finally
        {
            return false;
        }
    }

    /**
     * Retorna el PATH del archivo PDF generado
     * @param string $templateName
     * @param array $params
     * @param null $dbConnection
     * @return string
     * @throws \PHPJasper\Exception\ErrorCommandExecutable
     * @throws \PHPJasper\Exception\InvalidCommandExecutable
     * @throws \PHPJasper\Exception\InvalidFormat
     * @throws \PHPJasper\Exception\InvalidInputFile
     * @throws \PHPJasper\Exception\InvalidResourceDirectory
     */
    public function generatePdfWithDB(string $templateName, $params = array(), $dbConnection = null): string
    {
        try
        {
            $input      = resource_path() . "/jasper/templates/{$templateName}.jasper";
            $uniqueName = uniqid('r_');
            $output     = base_path() . "/vendor/geekcom/phpjasper/examples/$uniqueName";
            $options = [
                'format' => ['pdf'],
                'locale' => 'en',
                'params' => $params,
                'db_connection' => $dbConnection ?? self::getDBConnectionForJasper()
            ];

            $this->jasper->process($input, $output, $options)->execute();
            return base_path() ."/vendor/geekcom/phpjasper/examples/$uniqueName.pdf";
        }
        catch (\Exception $e)
        {
            throw $e;
        }
    }

    /**
     * Retorna los mensajes de error al momento de generar PDF
     * @return string
     */
    public function output() : string
    {
        return $this->jasper->output();
    }
}
