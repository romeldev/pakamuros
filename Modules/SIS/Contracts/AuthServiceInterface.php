<?php

namespace Modules\SIS\Contracts;

interface AuthServiceInterface
{
    public function authenticate(): ?string;
}
