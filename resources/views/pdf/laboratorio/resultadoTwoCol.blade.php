<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <!-- Styles -->
  <title></title>
</head>

<body>
  <div class="header title">
    Laboratorio Clinico
  </div>
  <div class="container">
    <div class="paciente">
      <div class="row">
        <div class="col-6">
          Paciente: {{$orden->ApellidosNombres}}
        </div>
        <div class="col-3">
          Edad: {{$orden->Edad}}
        </div>
        <div class="col-3">
          Sexo: {{$orden->Sexo}}
        </div>
      </div>
      <div class="row">
        <div class="col-3">
          Fecha: {{date('d-m-Y', strtotime($orden->FechaCreacion))}}
        </div>
        <div class="col-3">
          Servicio: {{$orden->DescripcionServicio}}
        </div>
        <div class="col-6">
          Dr: {{preg_replace('/[- ]+[0-9]+/', '', $orden->DescripcionMedicoTratante)}}
        </div>
      </div>
    </div>
    <table class="examenes col-12">
      @foreach (array_chunk($orden->examenes->toArray() , 2) as $examenR)
      <tr class="row">
        @foreach ($examenR as $examen)
        <td class="examen col-6">
          <table class="col-12 tborder">
            <thead class="tborder">
              <tr class="tborder">
                <th colspan="4" class="tborder">
                  <div class="title">{{$examen['Descripcion']}}</div>
                </th>
              </tr>
            </thead>
            <thead class="tborder">
              <tr class="tborder">
                <th>Medida</th>
                <th>Descripción</th>
                <th>Valor Ref.</th>
                <th>Resultado</th>
              </tr>
            </thead>
            <tbody class="tborder">
              @foreach ($examen['pruebas'] as $prueba)
              <tr class="tborder">
                <td>{{$prueba['Descripcion']}}</td>
                <td>{{$prueba['Medida']}}</td>
                <td>{{$prueba['ValorReferencial']}}</td>
                <td>{{$prueba['Resultado']}}</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </td>
        @endforeach
      </tr>
      @endforeach

    </table>
  </div>

</body>

</html>
<style type="text/css">
  body {
    font: 10pt Georgia, "Times New Roman", Times, serif;
    line-height: 1.3;
  }

  div.header {
    display: block;
    text-align: center;
    position: running(header);
    width: 100%;
  }

  div.title {
    font-weight: bold;
    text-align: center;
  }

  .container {
    padding-right: 15px;
    padding-left: 15px;
    /*
    margin-right: auto;
    margin-left: auto;*/
  }

  .paciente {
    padding: 10px 10px 10px 10px;
    border: 2px solid black;
    border-radius: 5px;
  }

  .examenes {
  }

  .examen {
    margin: 10px 10px 10px 10px;
    padding: 10px 10px 10px 10px;
  }

  div.footer {
    display: block;
    text-align: center;
    position: running(footer);
    width: 100%;
  }

  /* Fix overflow of headers and content */
  body {
    padding-top: 50px;
  }

 .tborder{
    border: 1px solid black;
    border-collapse: collapse;
  }

  th,
  td {
    padding-left: 10px;
    text-align: start;
  }

  .custom-page-start {
    margin-top: 50px;
  }

  .col-12 {
    float: left;
    width: 100%;
  }

  .col-6 {
    float: left;
    width: 50%;
  }

  .col-5 {
    float: left;
    width: 41.666666%;
  }

  .col-4 {
    float: left;
    width: 33.33333%;
  }

  .col-3 {
    float: left;
    width: 25%;
  }

  .col-2 {
    float: left;
    width: 16.6666%;
  }

  .col-1 {
    float: left;
    width: 8.333333%;
  }

  /* Clear floats after the columns */
  .row:after {
    content: "";
    display: table;
    clear: both;
  }
</style>