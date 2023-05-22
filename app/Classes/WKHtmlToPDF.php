<?php

namespace App\Classes;

use Barryvdh\Snappy\Facades\SnappyImage;
use Barryvdh\Snappy\Facades\SnappyPdf;
use Illuminate\Support\Facades\View;

class WKHtmlToPDF
{
    protected $snappy;
    protected $type = "pdf";
    protected $config = [];

    public function __construct(array $config = [], $type = "pdf")
    {
        $this->type = $type;
        $this->config = needle(config('snappy.' . $this->type . '.options'));
        //dd($this->config);
        $this->config->mergeArray($config);
        if ($this->type == "pdf") {
            $this->snappy = SnappyPdf::setOptions($this->config->toArray());
        } else {
            $this->snappy = SnappyImage::setOptions($this->config);
        }
    }
    public function __call($method, $parameters)
    {
        return call_user_func_array([$this->snappy, $method], $parameters);
    }
    public function getSnappy()
    {
        return $this->snappy;
    }

    public function loadHeaderView($view, $data = [])
    {
        $this->snappy->setOption('header-html', View::make($view, $data)->render());
        return $this;
    }

    public function loadHTML($view)
    {
        return $this->snappy->loadHTML($view->render());

        /*$file = 'data:image/png;base64,' . base64_encode($image->inline()->getContent());
        return [
            'format' => 'image',
            'file' => $file
        ];*/
    }

    /**
     * Load a View and convert to HTML
     *
     * @param string $view
     * @param array $data
     * @param array $mergeData
     * @return Pdf
     */
    public function loadView($view, $data = [], $mergeData = [], $pagebreak = false)
    {
        if ($pagebreak) {
            $this->snappy->loadHTML('<div style="page-break-before: always;"></div>');
        }

        return $this->snappy->loadView($view, $data, $mergeData);
    }

    /**
     * Make the PDF downloadable by the user
     *
     * @param string $filename
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function download($filename = 'document.pdf')
    {
        return $this->snappy->download($filename);
    }

    /**
     * Return a response with the PDF to show in the browser
     *
     * @param string $filename
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function stream($filename = 'document.pdf')
    {
        return $this->snappy->stream($filename);
    }
}
