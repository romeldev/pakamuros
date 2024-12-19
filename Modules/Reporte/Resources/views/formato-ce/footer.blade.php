<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Formato - Footer</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }

        .text-start { text-align: left;}
        .text-end { text-align: right; }
        .text-center { text-align: center; }

        .firma {
            width: 100%;
            background: none;
            margin: 0 auto;
            text-align: center;
        }

        .firma-label {
            border-top: 2px solid #000;
        }
    </style>
</head>
<body>
    <div class="clearfix">
        <div style="width: 50%; float: left;">
            <div class="firma" style="width: 280px">
                <div class="firma-value">
                    &nbsp; <br>
                    &nbsp; <br>
                    &nbsp; <br>
                    &nbsp; <br>
                </div>
                <div class="firma-label">
                    {{ $atencion->MedicoIngreso->Empleado->ApellidosNombres }} <br>
                    Colegiatura:  {{ $atencion->MedicoIngreso->Colegiatura }}
                </div>
            </div>
        </div>
  
    
    </div>
</body>
</html>