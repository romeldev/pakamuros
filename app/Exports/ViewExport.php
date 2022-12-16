<?php


namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;

class ViewExport implements FromView
{
    use Exportable;

    public $view;

    public function __construct($view)
    {
        $this->view = $view;
    }

    // public function setView($view)
    // {
    //     $this->view = $view;
    // }

    public function view(): View
    {
        return $this->view;
    }
}
