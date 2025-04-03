<?php

namespace Modules\SIS\Contracts;

interface PackageApiServiceInterface
{
    public function send(string $path): array;

    public function check(string $packageId): array;
}
