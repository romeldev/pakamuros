<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <title>
            <?php echo $__env->yieldContent('title', 'Bootstrap'); ?>
        </title>


       
       
        <?php echo cssInline('bootstrap336/css/bootstrap.min.css'); ?>


        
        <style type="text/css">
            .page {
                overflow: hidden;
                page-break-after: always;
            }

            .text-bold {
                font-weight: bold;
            }

            .text-cursive {
                font-style: italic;
            }


            body {
                font-size: 16px;
            }

            /* .table-borderless > tbody > tr > td,
            .table-borderless > tbody > tr > th,
            .table-borderless > tfoot > tr > td,
            .table-borderless > tfoot > tr > th,
            .table-borderless > thead > tr > td,
            .table-borderless > thead > tr > th {
                border: none !important;
            } */

            .noborder td, .noborder th {
                border: none !important;
            }


            .table-unbreaker {
                page-break-inside: avoid!important;
            }
            .table-breaker {
                page-break-inside: auto!important;
            }
        </style>



    </head>
    <body>
        
            <?php echo $__env->yieldContent('content'); ?>
        

        
        
    </body>
</html>
<?php /**PATH D:\developer\laravel\pakamuros\Modules/Emergencia\Resources/views/layouts/bootstrap.blade.php ENDPATH**/ ?>