<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

    <style>
        .break {
            page-break-inside: auto!important;
        }

    </style>
    @foreach ($markedImages as $markedImage)
        <div class="break">
            <img src="data:image/png;base64,{{$markedImage}}" width="100%">
        </div>
    @endforeach
</body>
</html>