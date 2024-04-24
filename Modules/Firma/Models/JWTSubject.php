<?php
namespace Modules\Firma\Models;

use Tymon\JWTAuth\Contracts\JWTSubject as JWTSubjectInterface;

class JWTSubject implements JWTSubjectInterface
{
    public function getJWTIdentifier()
    {
        return 0;
    }

    public function getJWTCustomClaims()
    {
        return [];
    }
}