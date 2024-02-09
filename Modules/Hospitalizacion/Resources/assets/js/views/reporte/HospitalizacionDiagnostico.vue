<template>
    <reporte-diagnostico :tipo="tipo"></reporte-diagnostico>
</template>
  
  <script>
  import ReporteDiagnostico from "../../../../../../Emergencia/Resources/assets/js/components/Reporte/ReporteDiagnostico";
  export default {
    components: { ReporteDiagnostico },
    data: ()=> ({
        tipo : 'H'
    }),
  };
  </script>
  
  <style>
  </style>
  