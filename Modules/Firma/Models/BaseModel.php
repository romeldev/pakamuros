<?php

namespace Modules\Firma\Models;

use Illuminate\Database\Eloquent\Model;

class BaseModel extends Model
{
    protected $connection = 'doc';

    const CREATED_AT = 'CreatedAt';

    const UPDATED_AT = 'UpdatedAt';
}
