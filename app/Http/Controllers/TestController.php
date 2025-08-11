<?php

namespace App\Http\Controllers;

use App\Services\ToolkitService;

class TestController extends Controller
{
    protected ToolkitService $toolkit;

    public function __construct(ToolkitService $toolkit)
    {
        $this->toolkit = $toolkit;
    }

    public function index()
    {

        
    }
}
