<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ticket</title>
    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/style_pdf_print.css') }}">

</head>

<body>
    <table>

        <body>
            <tr>
                <td width="20%">
                    <img src="{{ public_path('img/hosp-svg.jpg') }}" alt="" style="width: 160px; height: 60px;">
                </td>
                <td>
                    test
                </td>
                <td>
                    <img src={{ "data:image/png;base64,'" . DNS1D::getBarcodePNG('47297684', 'C128',3,33,array(1,1,1)) . "'" }}
                        alt="barcode" width="400" height="70" style="vertical-align:bottom"/>
                </td>
                <!--<td>
                    {!! DNS1D::getBarcodeHTML('4445645656', 'PHARMA2T') !!}
                </td>-->
            </tr>
        </body>
    </table>
</body>

</html>
