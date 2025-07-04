<?php

namespace Modules\Farmacia\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Farmacia\helpers\ICIDiarioDBFGenerator;

class IciDiarioController extends Controller
{

    public function generar()
    {
        ICIDiarioDBFGenerator::test();
        // ICIDiarioDBFGenerator::generate(
        //     $now->format('Y-m-d'),
        //     $now->format('Y-m-d')
        // );

    }
}
