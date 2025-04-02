<?php

namespace Modules\SIS\Contracts;

interface PackageServiceInterface
{
    public function send(string $path): array;

    public function check(string $packageId): array;
}
