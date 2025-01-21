<?php

namespace Modules\Refcon\Contracts;

interface RefconServiceInterface
{
    public function saveContrareferencia(array $payload): array;

}