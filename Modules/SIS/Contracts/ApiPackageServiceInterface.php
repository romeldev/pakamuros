<?php

namespace Modules\SIS\Contracts;

interface ApiPackageServiceInterface
{
    public function send(string $path): array;

    public function check(string $packageId): array;
}
