<?php

namespace App\Core;

use Imagick;
use ImagickPixel;
use ImagickDraw;

class MediaTool
{

    public static function imageToPdf3($images) 
    {
        $pdf = new Fpdf();

        // Recorrer el array de imágenes
        foreach ($images as $image) {
            $imageData = base64_decode($image);

            // Añadir una nueva página al PDF
            $pdf->AddPage();
            // Insertar la imagen en la página, ajustando su tamaño y posición
            $pdf->Image($imageData, 10, 10, 180, 260);
        }

        // Mostrar el PDF en el navegador
        $pdf->Output();
    }

    public static function imageToBase64($path)
    {
        $type = pathinfo($path, PATHINFO_EXTENSION);
        $data = file_get_contents($path);
        return base64_encode($data);
        // return 'data:image/' . $type . ';base64,' . base64_encode($data);
    }

    public static function putWatermark($imageB64, $watermarkB64)
    {
        // Decodificar las imágenes base64 en objetos Imagick
        $imagenPrincipal = new Imagick();
        $imagenPrincipal->readImageBlob(base64_decode($imageB64));

        $marcaDeAgua = new Imagick();
        $marcaDeAgua->readImageBlob(base64_decode($watermarkB64));

        // Obtener las dimensiones de la imagen principal
        $anchoImagenPrincipal = $imagenPrincipal->getImageWidth();
        $altoImagenPrincipal = $imagenPrincipal->getImageHeight();

        // Obtener las dimensiones de la marca de agua
        $anchoMarcaDeAgua = $marcaDeAgua->getImageWidth();
        $altoMarcaDeAgua = $marcaDeAgua->getImageHeight();

        // Definir la separación entre las marcas de agua (en este caso, se usa el ancho y alto de la marca de agua)
        $separacionX = $anchoMarcaDeAgua;
        $separacionY = $altoMarcaDeAgua;

        // Calcular la cantidad de marcas de agua que caben en la imagen principal
        $filas = ceil($altoImagenPrincipal / $separacionY);
        $columnas = ceil($anchoImagenPrincipal / $separacionX);

        // Iterar sobre las filas y columnas y aplicar la marca de agua en cada posición
        for ($fila = 0; $fila < $filas; $fila++) {
            for ($columna = 0; $columna < $columnas; $columna++) {
                $x = $columna * $separacionX;
                $y = $fila * $separacionY;
                $imagenPrincipal->compositeImage($marcaDeAgua, Imagick::COMPOSITE_OVER, $x, $y);
            }
        }

        // Convertir la imagen resultante a base64
        $imagenResultadoB64 = base64_encode($imagenPrincipal->getImageBlob());

        // Liberar la memoria
        $imagenPrincipal->destroy();
        $marcaDeAgua->destroy();

        // Devolver la imagen resultante en formato base64
        return $imagenResultadoB64;
    }

    public static function pdfToImage($pdfFilePath, $resolution=null, $format='png')
    {
        $imagick = new Imagick();

        if($resolution) {
            $imagick->setResolution($resolution[0], $resolution[0]);
        }

        // Leer el archivo PDF
        $imagick->readImage($pdfFilePath);

        // Convertir cada página del PDF en una imagen
        $images = [];
        foreach ($imagick as $pageNumber => $page) {
            // Establecer el formato de la imagen (por ejemplo, PNG)
            // $page->setImageFormat('png');
            $page->setImageFormat($format);

            // Convertir la página a base64
            $base64Image = base64_encode($page->getImageBlob());

            // Agregar la imagen base64 al array
            $images[] = $base64Image;
        }

        return $images;
    }

    public static function imageToPdf0($base64Images)
    {
        // Crear un nuevo objeto PDF
        $pdf = new \FPDF();

        // Recorrer las imágenes y agregarlas al PDF
        foreach ($base64Images as $base64Image) {
            $imageData = base64_decode($base64Image);
            // Agregar una página al PDF
            $pdf->AddPage();
            // Insertar la imagen en la página
            $pdf->Image('@' . $imageData);

            // $pdf->Image('@' . $imageData, 10, 10, 190); // Ajusta las coordenadas y el tamaño según tus necesidades
        }

        // Obtén el contenido del PDF como una cadena de bytes
        $pdfContent = $pdf->Output('output.pdf', 'S');

        // Convertir el contenido del PDF a base64
        $pdfBase64 = base64_encode($pdfContent);

        return $pdfBase64;
    }

    public static function imageToPdf($images)
    {
        $pdf = new Imagick();

        foreach ($images as $image) {
            // Decodificar la imagen base64
            $imageData = base64_decode($image);

            // Crear un nuevo objeto Imagick para cada imagen
            $imagePage = new Imagick();
            $imagePage->readImageBlob($imageData);

            $pdf->addImage($imagePage);
        }

        // Establecer la resolución y la calidad (opcional)
        // $pdf->setImageResolution(300, 300);
        // $pdf->setImageCompressionQuality(80);

        // Convertir el PDF a base64
        $pdf->setImageFormat('pdf');
        $pdfData = $pdf->getImageBlob();
        $pdf->clear();
        $pdf->destroy();

        // Convertir el PDF a base64
        $pdfBase64 = base64_encode($pdfData);

        return $pdfBase64;
    }

    public static function imageToPdf2($images, $size='A4')
    {
        // Crea un objeto TCPDF
        // $pdf = new \TCPDF();
        $pdf = new \TCPDF('P', 'mm', $size, true, 'UTF-8', false);

        // Establece el formato del papel y la orientación (por ejemplo, A4 y orientación vertical)


        // Itera sobre las imágenes y agrega cada una al PDF
        foreach ($images as $image) {

            $pdf->setPrintHeader(false);

            // Agregar una nueva página para la próxima imagen
            $pdf->AddPage();

            // Decodificar la imagen base64
            $imageData = base64_decode($image);

            // Obtener el tamaño de la página actual
            $pageWidth = $pdf->getPageWidth();
            $pageHeight = $pdf->getPageHeight();

            // Calcular el ancho y la altura de la imagen para que ocupe todo el ancho de la página
            $imageWidth = $pageWidth;
            $imageHeight = $pageWidth / (imagesx(imagecreatefromstring($imageData)) / imagesy(imagecreatefromstring($imageData)));


            // dd([
            //     'pageWidth' => $pageWidth,
            //     'pageHeight' => $pageHeight,
            //     'imageWidth' => $imageWidth,
            //     'imageHeight' => $imageHeight,
            // ]);

            // Agregar la imagen al PDF centrada en la página
            // $pdf->Image('@' . $imageData, 0, 0, $imageWidth, $imageHeight);
            $pdf->Image('@' . $imageData, 0, 0, $imageWidth, $imageHeight, '', '', '', true, 300, '', false, false, 0, false, false, false);

            // $pdf->Image('@' . $imageData, 0, 0);
        }

        // Obtén el contenido del PDF como una cadena de bytes
        $pdfContent = $pdf->Output('output.pdf', 'S');

        // Convertir el contenido del PDF a base64
        $pdfBase64 = base64_encode($pdfContent);

        return $pdfBase64;
    }

    public static function makeWatermark($text, $fontSize, $opacity = 0, $fontFile = null)
    {
        // Crear un objeto Imagick para la marca de agua
        $marcaDeAgua = new Imagick();

        // Configurar el tamaño de la imagen de la marca de agua en función del texto y el tamaño de fuente
        $draw = new ImagickDraw();
        $draw->setFont("Arial"); // Fuente por defecto de Imagick (puedes cambiarla)
        $draw->setFontSize($fontSize);
        $metrics = $marcaDeAgua->queryFontMetrics($draw, $text);

        // Obtener las dimensiones del texto
        $textWidth = $metrics['textWidth'];
        $textHeight = $metrics['textHeight'];

        // Configurar el tamaño de la imagen de la marca de agua
        $marcaDeAgua->newImage($textWidth + 20, $textHeight + 20, new ImagickPixel('transparent')); // Ajusta el margen según tus necesidades
        $marcaDeAgua->setImageFormat('png'); // Formato de imagen (png para transparencia)

        // Crear un objeto ImagickDraw para dibujar el texto en la marca de agua
        $draw = new ImagickDraw();
        $draw->setFillColor('rgba(0, 0, 0, ' . $opacity . ')'); // Configurar color de texto con transparencia
        $draw->setFont("Arial"); // Fuente por defecto de Imagick (puedes cambiarla)
        $draw->setFontSize($fontSize); // Tamaño de fuente
        // $draw->setTextAlignment(Imagick::ALIGN_CENTER); // Alineación del texto en el centro

        // Calcular la posición del texto en el centro de la marca de agua
        $x = ($marcaDeAgua->getImageWidth() - $textWidth) / 2;
        $y = ($marcaDeAgua->getImageHeight() - $textHeight) / 2 + $textHeight; // Ajusta la posición vertical según tus necesidades

        // Dibujar el texto en la marca de agua
        $marcaDeAgua->annotateImage($draw, $x, $y, 0, $text);

        // Obtener la imagen de la marca de agua como base64
        $marcaDeAguaBase64 = base64_encode($marcaDeAgua->getImageBlob());

        // Liberar la memoria
        $marcaDeAgua->destroy();

        return $marcaDeAguaBase64;
    }
}
