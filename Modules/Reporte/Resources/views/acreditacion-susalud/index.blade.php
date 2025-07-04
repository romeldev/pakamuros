<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Solicitud de Atención Médica</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      font-size: 13px;
      margin: 30px;
    }

    h2, h3 {
      text-align: center;
      margin-bottom: 5px;
    }

    .section {
      border: 1px solid #000;
      padding: 10px;
      margin-bottom: 15px;
    }

    .row {
      display: flex;
      flex-wrap: wrap;
      margin-bottom: 5px;
    }

    .col {
      flex: 1;
      min-width: 150px;
      margin-right: 10px;
    }

    .signature-box {
      display: flex;
      justify-content: space-between;
      margin-top: 30px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    th, td {
      border: 1px solid black;
      padding: 3px 6px;
      text-align: left;
    }

    .small {
      font-size: 11px;
    }
  </style>
</head>
<body>
  <h2>ORDEN DE ATENCIÓN MÉDICA</h2>
  <h3>N° 000551715</h3>

  <div class="section">
    <strong>Datos de Paciente</strong>
    <div class="row">
      <div class="col">Apellidos y Nombres: CHAVEZ RODRIGUEZ JOSE DAVID</div>
      <div class="col">Sexo: MASCULINO</div>
      <div class="col">Fecha Nacimiento: 12/04/2001</div>
    </div>
    <div class="row">
      <div class="col">Edad: 24</div>
      <div class="col">Tipo Doc: DNI</div>
      <div class="col">Doc. Identidad: 71949473</div>
    </div>
    <div class="row">
      <div class="col">Estado: VIGENTE</div>
      <div class="col">Nº Asegurado: 2-71949473</div>
      <div class="col">Inicio Vigencia:</div>
      <div class="col">Fin Vigencia: 15/03/2017</div>
    </div>
    <div class="row">
      <div class="col">Especialidad:</div>
    </div>
  </div>

  <div class="section">
    <strong>Datos de Titular</strong>
    <div class="row">
      <div class="col">Apellidos y Nombres: CHAVEZ RODRIGUEZ JOSE DAVID</div>
      <div class="col">Tipo Afiliación: REGULAR</div>
    </div>
    <div class="row">
      <div class="col">Tipo Doc: DNI</div>
      <div class="col">Doc. Identidad: 71949473</div>
      <div class="col">Nº Contrato/Poliza:</div>
    </div>
    <div class="row">
      <div class="col">Moneda: SOLES</div>
      <div class="col">N° Plan:</div>
      <div class="col">Contratante:</div>
    </div>
  </div>

  <div class="section">
    <strong>Beneficio Autorizado</strong>
    <table>
      <thead>
        <tr>
          <th>Código Beneficio</th>
          <th>Restricciones</th>
          <th>Copago Fijo</th>
          <th>Copago Variable</th>
          <th>Fin Carencia</th>
          <th>Observación</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>8P01 P01</td>
          <td>Ninguna</td>
          <td>0.00</td>
          <td>SOLES POR SERVICIO</td>
          <td></td>
          <td>CUBIERTO AL 100%</td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="section">
    <strong>Para ser tratado por el Médico Tratante</strong>
    <div class="row">
      <div class="col">¿Qué síntomas y signos presenta el paciente?</div>
    </div>
    <div class="row">
      <div class="col">Tiempo de Enfermedad:</div>
    </div>
    <div class="row">
      <div class="col">¿Antecedentes? [ ] Sí [ ] No</div>
    </div>
    <div class="row">
      <div class="col">¿Interconsultas? [ ] Sí [ ] No</div>
      <div class="col">¿Exámenes especializados? [ ] Sí [ ] No</div>
      <div class="col">¿Procedimiento quirúrgico? [ ] Sí [ ] No</div>
    </div>
  </div>

  <div class="section signature-box">
    <div>
      <strong>VISACIÓN EN EL PUNTO DE ATENCIÓN</strong><br><br>
      (Firma y sello del punto de atención del paciente)
    </div>
    <div>
      <strong>VISACIÓN DEL MÉDICO TRATANTE</strong><br><br>
      (Firma y sello del Médico Tratante)
    </div>
  </div>

  <div class="section">
    <strong>Para ser llenado por Médico Auditor de la IAFAS</strong>
    <div class="row">
      <div class="col">Cubierto: [ ] Sí [ ] No</div>
      <div class="col">Auditoría: En Clínica / En Base</div>
      <div class="col">Motivo / Causa:</div>
    </div>
    <div class="row">
      <div class="col">Fecha:</div>
      <div class="col">Firma y sello:</div>
    </div>
  </div>

  <div class="small">
    <strong>IMPORTANTE:</strong> La información suscrita es verídica y los médicos tratantes están autorizados para proporcionar cualquier información del acto médico relacionado a la atención...
  </div>
</body>
</html>
