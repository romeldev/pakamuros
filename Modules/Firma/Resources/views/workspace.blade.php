<!DOCTYPE html>
<html>

<head>
    <title>Firma Peru Web</title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge, chrome=1" />
    <meta name="description" content="" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta http-equiv="content-type" content="text/html; charset=UTF-8" />

    <meta name="csrf-token" id="csrf-token" content="{{ csrf_token() }}">

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>

    Proceso: <span id="message" style="font-weight: bold;"></span> <br>

    <script type="text/javascript">
        var jqFirmaPeru = jQuery.noConflict(true);


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function signatureInit(data) {
            var message = "PROCESO INICIADO";
            var token = @json($token);

            $.post('/api/firma/process/start', {message, token})
            .then( res => {
                setMessage(message, 'blue');
            })
            .catch( err => {
                console.error(err.message);
            });
        }

        function signatureOk(data) {
            var message = 'DOCUMENTO FIRMADO';
            var token = @json($token);

            $.post('/api/firma/process/ok', {message, token})
            .then( res => {
                setMessage(message, 'green');
            })
            .catch( err => {
                console.error(err.message);
            });
        }

        function signatureCancel() {
            var message = 'OPERACION CANCELADA';
            var token = @json($token);

            $.post('/api/firma/process/cancel', {message, token})
            .then( res => {
                setMessage(message, 'red');
            })
            .catch( err => {
                console.error(err.message);
            });
        }

        //Funciones del integrador:
        function sendParam() {
            var span = document.getElementById('message')
            span.innerHTML = 'CONFIGURANDO...';
            span.style.color = 'black';

            var param = @json($param);
            var port = @json($port);
            startSignature (port, param);
        }

        function setMessage(message='', color='black') {
            var span = document.getElementById('message')
            span.innerHTML = message;
            span.style.color = color;
        }

        $(document).ready(function () {
            sendParam();
        });

    </script>

    <!-- Poner la URL del servicio firmaperu.min.js -->
    <script src="https://apps.firmaperu.gob.pe/web/clienteweb/firmaperu.min.js"></script>
    <div id="addComponent" style="display: none;"></div>
</body>

</html>