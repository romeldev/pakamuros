<?php

namespace Modules\Farmacia\Http\Middleware;

use Closure;

class InputRequest
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \Closure $next
     * @param  $type
     * @param  $service
     * @return mixed
     * @throws \Exception
     */
    public function handle($request, Closure $next, $type, $service)
    {
        $request->replace($this->setInputs($request, $type, $service));
        return $next($request);
    }

    private function setInputs($inputs, $type, $service) : array
    {
        $class = "Modules\\Farmacia\\Http\\Requests\\Inputs\\".ucfirst($type)."Input";
        return $class::set($inputs, $service);
    }
}
