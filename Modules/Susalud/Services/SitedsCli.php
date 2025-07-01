<?php

namespace Modules\Susalud\Services;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class SitedsCli
{
    protected string $bin;

    const DECODE = 'decode';

    const ENCODE = 'encode';

    public function __construct()
    {
        $this->loadBin();
    }

    private function loadBin()
    {
        $this->bin = 'D:/developer/java/siteds/target/siteds-1.0-SNAPSHOT.jar';
    }

    public function exec(string $action, string $txn, string $input): string
    {
        if (!in_array($action, [self::DECODE, self::ENCODE])) {
            throw new \InvalidArgumentException("Invalid action: $action");
        }

        $process = new Process([
            'java', '-jar', $this->bin,
            $action,
            "--txn=$txn",
            "--input=$input",
        ]);

        $process->run();

        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }

        return $process->getOutput();
    }

    public static function encode(string $txn, array $beanArr): string
    {
        $input = base64_encode(json_encode($beanArr));
        $siteds = new self();
        $output = $siteds->exec(self::ENCODE, $txn, $input);
        return base64_decode($output);
    }

    public static function decode(string $txn, string $x12Str): array
    {
        $input = base64_encode($x12Str);
        $siteds = new self();
        $output = $siteds->exec(self::DECODE, $txn, $input);
        $decoded = base64_decode($output);
        return json_decode($decoded, true);
    }
}
