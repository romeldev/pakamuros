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
    // await this.$store.dispatch("repo/maestras/getData");

    const serviciosEmergencia = this.$store.state.repo.maestras?.servicios.filter(servicio => servicio.IdTipoServicio==2)

    const IdServiciosEmergencia = serviciosEmergencia.map(servicio => servicio.IdServicio)

    const medicosEmergencia = this.$store.state.repo.maestras.medicos.filter(medico => {
      return medico.Servicios.some( IdServicio => IdServiciosEmergencia.includes(IdServicio))
    })

    const medicosPorServicio = await this.$store.dispatch("repo/maestras/medicosPorServicio", 1359);

    const medicosPorTipoServicio = await this.$store.dispatch("repo/maestras/medicosPorTipoServicio", 2);

    console.log(medicosPorServicio, medicosPorTipoServicio)
  },

  methods: {
    onTest(){

    }
  },
};
</script>

<style>
</style>
