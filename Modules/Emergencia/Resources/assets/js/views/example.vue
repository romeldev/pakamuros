<template>
  <div class="mt-3">
    <!-- <BuscadorDiagnostico ref="BuscadorDiagnostico" />
    <BuscadorPaciente/> -->
    <BuscadorMedico/>

  </div>
</template>

<script>
// import Alta from './../components/Alta/Index.vue'
// import EvolucionPrescripcion from './../components/Evolucion/EvolucionPrescripcion.vue'
// import EvolucionDietas from './../components/EvolucionDieta/Index.vue'
import Alergias from "./../components/Alergia/Index.vue";
// import Speaker from './Speaker.vue'

import Panel from "./../components/Panel/Panel.vue";

export default {
  components: {
    // AtencionDashboard,
    // EvolucionPrescripcion,
    // EvolucionDietas,
    // Speaker,
    Panel,
    Alergias,
  },

  data() {
    return {
      paciente: {
        IdPaciente: "72155",
        PrimerNombre: "ROMEL",
      },
    };
  },

  async mounted() {
    await this.$store.dispatch("repo/maestrsas/getData");
  },

  methods: {},
};
</script>

<style>
</style>
