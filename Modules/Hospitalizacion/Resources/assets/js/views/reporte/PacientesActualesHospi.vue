<template>
    <pacientes-actuales :tipo="tipo"></pacientes-actuales>
</template>
  
<script>
  import PacientesActuales from "../../../../../../Emergencia/Resources/assets/js/components/Reporte/PacientesActuales.vue";
  export default {
    components: { PacientesActuales },
    data: ()=> ({
        tipo : 'H'
    }),
  };
</script>
  
<style>
</style>
  