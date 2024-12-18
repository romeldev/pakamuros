<?php

namespace Modules\Firma\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class SevenZipService
{
    public function unzip($sourcePath)
    {
        $outputPath = $this->createTempFolder('u7z_');

        // Comando para descomprimir usando 7z
        $command = "7z x " . escapeshellarg($sourcePath) . " -o" . escapeshellarg($outputPath);

        // Ejecutar el comando de descompresión y capturar el código de salida
        $output = [];
        $returnVar = 0;
        exec($command, $output, $returnVar);

        // Verificar si la descompresión fue exitosa
        if ($returnVar === 0) {
            return $outputPath; // La descompresión fue exitosa
        } else {
            // Manejo de errores: puedes lanzar una excepción o devolver un mensaje de error
            throw new \Exception("Error al descomprimir el archivo. Código de error: $returnVar");
        }
    }

    public function zipFiles(array $items)
    {
        $tempFolder = $this->createTempFolder();
        foreach($items as $item) {
            if($item['sourceType'] === 'url'){
                $content = file_get_contents($item['sourceContent']);
                $filename = $item['fileName'];
                $path = $tempFolder . DIRECTORY_SEPARATOR . $filename;
                file_put_contents($path, $content);
            }
        }

        $outputPath = $this->zipFolder($tempFolder);
        // Elimina la carpeta temporal
        $this->deleteFolder($tempFolder);

        return $outputPath;
    }

    public function zipFolder($sourcePath)
    {
        $outputPath = $sourcePath . '.7z';

        $sourcePath = $sourcePath.DIRECTORY_SEPARATOR . '*'; // Incluye solo los archivos y carpetas dentro de 'pdf'

        $command = "7z a -t7z " . escapeshellarg($outputPath) . " " . escapeshellarg($sourcePath) . " -r";

        // Ejecuta el comando
        $output = null;
        $returnCode = null;
        exec($command, $output, $returnCode);

        // Verifica si el comando fue exitoso
        if ($returnCode === 0) {
            // echo "Archivo .7z creado exitosamente: $outputPath";
            return $outputPath;
        } else {
            // echo "Error al crear el archivo .7z. Código de error: $returnCode";
            // print_r($output); // Muestra la salida para diagnosticar problemas
            throw new \Exception("Error al crear el archivo .7z. Código de error: $returnCode");
        }
    }

    public function createTempFolder($prefix = '7z_')
    {
        $tempDirBase = sys_get_temp_dir();
        $tempFolder = $tempDirBase.DIRECTORY_SEPARATOR. $prefix . uniqid();
        if (!file_exists($tempFolder)) mkdir($tempFolder, 0777, true);
        return $tempFolder;
    }

    public function deleteFolder($path)
    {
        $success = false;
        if (File::exists($path)) {
            $success = File::deleteDirectory($path);
        }

        Log::info('deleteFolder', [
            'success' => $success,
            'path' => str_replace('\\', '/', $path)
        ]);

        return $success;
    }

    public function deleteFile($path)
    {
        $success = false;
        if (File::exists($path)) {
            $success = File::delete($path);
        }

        Log::info('deleteFile', [
            'success' => $success,
            'path' => str_replace('\\', '/', $path)
        ]);
    }
}