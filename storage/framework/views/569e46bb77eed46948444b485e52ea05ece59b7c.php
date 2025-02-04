<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <title>Layout</title>

        <style>

            /* @page  { margin: 20px; } */
            /* body { margin: 10px; } */



            .text-center { text-align: center }
            .text-right { text-align: right }

            .text-bold {
                font-weight: bold !important;
            }

            .font-size-9 { font-size: 9px }
            .text-size-12 { font-size: 12px }
            .text-size-14 { font-size: 14px }
            .text-size-16 { font-size: 16px }
            .text-size-18 { font-size: 18px }

            .width-100 { width: 100px; }
            .width-90 { width: 90px; }
            .width-80 { width: 80px; }
            .width-70 { width: 70px; }
            .width-80 { width: 80px; }
            .width-40 { width: 40px; }

            .text-italic { font-style: italic; }

            hr.dashed {
                border: 0px;
                border-top: 1px dashed;
            }

            body {
                font-size: 10px !important;
                font-family: Arial, Helvetica, sans-serif;
            }

            .table {
                border-collapse: collapse !important;
                width: 100%;
            }

        </style>
    </head>
    <body>



        <?php echo $__env->yieldContent('content'); ?>

    </body>
</html>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Emergencia\Resources/views/layouts/simple-ticket.blade.php ENDPATH**/ ?>