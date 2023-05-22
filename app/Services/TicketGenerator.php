<?php

namespace App\Services;

use Dompdf\Dompdf;
// https://stackoverflow.com/questions/26691304/dompdf-how-to-make-pdfs-height-automatic
class TicketGenerator {

    public $html;

    public $width;

    public $baseHeight = 80;

    public static function make($html, $width=80, $baseHeight=80)
    {
        $generator = new TicketGenerator();
        $generator->html = $html;
        $generator->width = TicketGenerator::mm2pt($width);
        $generator->baseHeight = TicketGenerator::mm2pt($baseHeight);
        return $generator->render();
    }

    public function render()
    {
        $pages = $this->calPageCount();
        // dd($pages);

        $size = [
            0,
            0,
            $this->width,
            ($this->baseHeight * $pages) + 0,
        ];

        $size0 = [
            0,
            0,
            $this->width,
            $this->baseHeight,
        ];


        $dompdf = \App::make('dompdf.wrapper');
        // $dompdf = new DOMPDF();
        $dompdf->setPaper($size);
        $dompdf->loadHtml($this->html);
        // $dompdf->render();
        // return $dompdf->stream('orden.pdf' , array( 'Attachment' => 0 ));
        return $dompdf->stream();
    }

    public function calPageCount() {
        // $dompdf = new Dompdf();
        $dompdf = \App::make('dompdf.wrapper');

        $size = [
            0,
            0,
            $this->width,
            $this->baseHeight,
        ];

        $dompdf->setPaper($size);
        $dompdf->loadHtml($this->html);
        // $dompdf->render();

        $dompdf->getDompdf()->render();
        $pageCount = $dompdf->getDompdf()->getCanvas()->get_page_number();
        unset( $dompdf );
        return $pageCount;
    }

    public static function mm2pt( $cant )
    {
        return $cant * 2.83465;
    }
}