<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Snappy PDF / Image Configuration
    |--------------------------------------------------------------------------
    |
    | This option contains settings for PDF generation.
    |
    | Enabled:
    |
    |    Whether to load PDF / Image generation.
    |
    | Binary:
    |
    |    The file path of the wkhtmltopdf / wkhtmltoimage executable.
    |
    | Timout:
    |
    |    The amount of time to wait (in seconds) before PDF / Image generation is stopped.
    |    Setting this to false disables the timeout (unlimited processing time).
    |
    | Options:
    |
    |    The wkhtmltopdf command options. These are passed directly to wkhtmltopdf.
    |    See https://wkhtmltopdf.org/usage/wkhtmltopdf.txt for all options.
    |
    | Env:
    |
    |    The environment variables to set while running the wkhtmltopdf process.
    |
    */

    'pdf' => [
        'enabled' => true,
        'binary'  => base_path(env('WKHTML_PDF_BINARY')),
        'timeout' => false,
        'options' => [
            // Global options
            'collate' => null,
            'no-collate' => null,
            'cookie-jar' => null,
            'copies' => null,
            'dpi' => null,
            'extended-help' => null,
            'grayscale' => null,
            'help' => null,
            'htmldoc' => null,
            'ignore-load-errors' => null, // old v0.9
            'image-dpi' => null,
            'image-quality' => null,
            'license' => null,
            'log-level' => null,
            'lowquality' => false,
            'manpage' => null,
            'margin-bottom' => 15,
            // 'margin-left' => 15,
            'margin-left' => 15,
            'margin-right' => 15,
            'margin-top' => 18,
            'orientation' => null,
            'page-height' => null,
            'page-size' => null,
            'page-width' => null,
            'no-pdf-compression' => null,
            'quiet' => null,
            'read-args-from-stdin' => null,
            'readme' => null,
            'title' => null,
            'use-xserver' => null,
            'version' => null,
            // Outline options
            'dump-default-toc-xsl' => null,
            'dump-outline' => null,
            'outline' => null,
            'no-outline' => null,
            'outline-depth' => null,
            'output-format' => null,
            // Page options
            'allow' => null,
            'background' => null,
            'no-background' => null,
            'bypass-proxy-for' => null,
            'cache-dir' => null,
            'checkbox-checked-svg' => null,
            'checkbox-svg' => null,
            'cookie' => null,
            'custom-header' => null,
            'custom-header-propagation' => null,
            'no-custom-header-propagation' => null,
            'debug-javascript' => null,
            'no-debug-javascript' => null,
            'default-header' => null,
            'encoding' => null,
            'disable-external-links' => null,
            'enable-external-links' => null,
            'disable-forms' => null,
            'enable-forms' => null,
            'images' => null,
            'no-images' => null,
            'disable-internal-links' => null,
            'enable-internal-links' => null,
            'disable-javascript' => null,
            'enable-javascript' => null,
            'javascript-delay' => null,
            'keep-relative-links' => null,
            'load-error-handling' => null,
            'load-media-error-handling' => null,
            'disable-local-file-access' => null,
            'enable-local-file-access' => null,
            'minimum-font-size' => null,
            'exclude-from-outline' => null,
            'include-in-outline' => null,
            'page-offset' => null,
            'password' => null,
            'disable-plugins' => null,
            'enable-plugins' => null,
            'post' => null,
            'post-file' => null,
            'print-media-type' => null,
            'no-print-media-type' => null,
            'proxy' => null,
            'proxy-hostname-lookup' => null,
            'radiobutton-checked-svg' => null,
            'radiobutton-svg' => null,
            'redirect-delay' => null, // old v0.9
            'resolve-relative-links' => null,
            'run-script' => null,
            'disable-smart-shrinking' => null,
            'enable-smart-shrinking' => null,
            'ssl-crt-path' => null,
            'ssl-key-password' => null,
            'ssl-key-path' => null,
            'stop-slow-scripts' => null,
            'no-stop-slow-scripts' => null,
            'disable-toc-back-links' => null,
            'enable-toc-back-links' => null,
            'user-style-sheet' => null,
            'username' => null,
            'viewport-size' => null,
            'window-status' => null,
            'zoom' => null,
            // Headers and footer options
            'footer-center' => null,
            'footer-font-name' => 'Arial',
            'footer-font-size' => 8,
            // 'footer-html' => '<div style="text-align: center;"><small>Generado por <a href="http://sgh.intranet">SGH INTRANET</a></small></div>',
            'footer-left' => 'SGH',
            'footer-line' => true,
            'no-footer-line' => null,
            'footer-right' => 'Página [page] de [toPage]',
            'footer-spacing' => 2,
            'header-center' => null,
            'header-font-name' => null,
            'header-font-size' => 8,
            'header-html' => '<div style="text-align: center;"><small>Generado por <a href="http://sgh.intranet">SGH INTRANET</a></small></div>',
            'header-left' => 'SGH',
            'header-line' => true,
            'no-header-line' => null,
            'header-right' => 'Página [page] de [toPage]',
            'header-spacing' => 5,
            'replace' => null,
            // Cover object
            'cover' => null,
            // TOC object
            'toc' => null,
            // TOC options
            'disable-dotted-lines' => null,
            'toc-depth' => null, // old v0.9
            'toc-font-name' => null, // old v0.9
            'toc-l1-font-size' => null, // old v0.9
            'toc-header-text' => null,
            'toc-header-font-name' => null, // old v0.9
            'toc-header-font-size' => null, // old v0.9
            'toc-level-indentation' => null,
            'disable-toc-links' => null,
            'toc-text-size-shrink' => null,
            'xsl-style-sheet' => null,
        ],
        'env'     => [],
    ],

    'image' => [
        'enabled' => true,
        'binary'  => base_path(env('WKHTML_IMG_BINARY')),
        'timeout' => false,
        'options' => [
            'crop-h' => true,
            'crop-w' => true,
            'crop-x' => true,
            'crop-y' => true,
            'crop-factor' => true,
            'crop-factor-x' => true,
            'crop-factor-y' => true,
            'crop-factor-offset-x' => true,
            'crop-factor-offset-y' => true,
            'crop-factor-tolerance' => true,
            'crop-factor-tolerance-x' => true,
            'crop-factor-tolerance-y' => true,
            'crop-factor-tolerance-offset-x' => true,
            'crop-factor-tolerance-offset-y' => true,
            'crop-factor-tolerance-factor' => true,
            'crop-factor-tolerance-factor-x' => true,
            'crop-factor-tolerance-factor-y' => true,
            'crop-factor-tolerance-factor-offset-x' => true,
            'crop-factor-tolerance-factor-offset-y' => true,
            'crop-factor-tolerance-factor-tolerance' => true,
            'crop-factor-tolerance-factor-tolerance-x' => true,
            'crop-factor-tolerance-factor-tolerance-y' => true,
            'crop-factor-tolerance-factor-tolerance-offset-x' => true,
            'crop-factor-tolerance-factor-tolerance-offset-y' => true,
            'crop-factor-tolerance-factor-tolerance-factor' => true,
            'crop-factor-tolerance-factor-tolerance-factor-x' => true,
            'crop-factor-tolerance-factor-tolerance-factor-y' => true,
            'crop-factor-tolerance-factor-tolerance-factor-offset-x' => true,
            'crop-factor-tolerance-factor-tolerance-factor-offset-y' => true,
            'crop-factor-tolerance-factor-tolerance-factor-tolerance'
        ],
        'env'     => [],
    ],

];
