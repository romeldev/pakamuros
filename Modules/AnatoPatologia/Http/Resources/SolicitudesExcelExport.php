<?php
namespace Modules\AnatoPatologia\Http\Resources;

use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class SolicitudesExcelExport  implements FromView
{
    public $view;

    public function __construct($view)
    {
        $this->view = $view;
    }
    public function view(): View
    {
        return $this->view;
    }
}