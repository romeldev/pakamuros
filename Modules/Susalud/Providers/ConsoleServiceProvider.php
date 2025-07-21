<?php

namespace Modules\Susalud\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\File;
use Illuminate\Console\Command;

class ConsoleServiceProvider extends ServiceProvider
{
    public function register()
    {
        $commands = [];

        $consolePath = __DIR__ . '/../Console';
        // $consolePath = module_path('Susalud', '/Console');

        if (File::exists($consolePath)) {
            foreach (File::allFiles($consolePath) as $file) {
                $class = $this->getClassFromFile($file->getRealPath());

                if ($class && class_exists($class) && is_subclass_of($class, Command::class)) {
                    $commands[] = $class;
                }
            }
        }

        if (!empty($commands)) {
            $this->commands($commands);
        }
    }

    protected function getClassFromFile($path)
    {
        $contents = file_get_contents($path);
        preg_match('/^namespace\s+(.+);/m', $contents, $ns);
        preg_match('/^class\s+(\w+)/m', $contents, $class);
        return isset($ns[1], $class[1]) ? $ns[1] . '\\' . $class[1] : null;
    }
}
