<?php

namespace App\Classes;

use Zebra\Client;
use Zebra\Zpl\Image;
use Zebra\Zpl\Builder;
use Zebra\Zpl\GdDecoder;
use Barryvdh\Snappy\Facades\SnappyImage;

class ImageReport
{
    protected $snapy;
    protected $config = [];

    public function __construct(array $config = [])
    {
        if (count($config) > 0) {
            $this->config = $config;
        } else {
            $this->config = [
                'width' => 2108,
                'height' => 113
            ];
        }
        $this->snapy = SnappyImage::setOptions($this->config);
        return $this->snapy;
    }

    public function loadHTML($view)
    {
        // return $view;
        $image =  $this->snapy->loadHTML($view->render());

        /*$file = 'data:image/png;base64,' . base64_encode($image->inline()->getContent());
        return [
            'format' => 'image',
            'file' => $file
        ];*/
        return $image->inline();
    }

    public function getZPL($view, $host='10.0.0.50')
    {
        $image = $this->loadHTML($view);
        $decoder = GdDecoder::fromString($image->getContent());
        $image = new Image($decoder);

        $zpl = new Builder();
        $zpl->fo(50, 50)->gf($image)->fs();

        $client = new Client($host);
        $client->send($zpl);
    }
}
