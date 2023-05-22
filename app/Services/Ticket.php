<?php

namespace App\Services;

class Ticket {

    public static function generate($html, $format = 80, $height = null, $title=null)
    {
        // boost the memory limit if it's low ;)
        ini_set('memory_limit', '256M');
        $init_height = 200;
        $config = [
            'format' => [$format, $init_height],
            'margin_left' => 3,
            'margin_right' => 4,
            'margin_top' => 0,
            'margin_bottom' => 0,
        ];
        if ($height) {
            $config['format'] = [$format, $height];
            $pdf = mpdfclass($config, false);
        } else {
            $pdf = mpdfclass($config, false);
        }
        $pdf->loadHTML($html);
        $pageTotal = $pdf->getMpdf()->page;
        //change height of page
        if ($pageTotal > 1) {
            if ($height) {
                $init_height = $height;
            }
            $new_height = ($init_height * ($pageTotal - 1))  + $pdf->getMpdf()->y;
            self::generate($format, $new_height);
        }

        // $title = $title?? 'Ticket.pdf';
        return $pdf->stream($title, 'I');
    }

}
