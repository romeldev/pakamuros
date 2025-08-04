<?php

namespace Modules\Susalud\Support;

class ExecutionTimer
{
    protected static array $timers = [];

    public static function begin(string $label = 'process'): void
    {
        self::$timers[$label] = microtime(true);
    }

    public static function commit(string $label = 'process'): float
    {
        if (!isset(self::$timers[$label])) {
            throw new \RuntimeException("Not started '{$label}'");
        }

        $duration = microtime(true) - self::$timers[$label];
        unset(self::$timers[$label]);


        $message = "[{$label}] take " . round($duration, 4) . " seconds";

        \Log::info($message);

        // Mostrar en consola si aplica
        if (app()->runningInConsole()) {
            echo $message . PHP_EOL;
        }

        return $duration;
    }
}