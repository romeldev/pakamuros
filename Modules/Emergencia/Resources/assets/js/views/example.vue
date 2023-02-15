<template>
  <div class="mt-3">

    <!-- <BuscadorDiagnostico ref="BuscadorDiagnostico" />
    <BuscadorPaciente/> -->
    <!-- <BuscadorMedico/> -->
    <AltaForm ref="AltaForm" />


  </div>
</template>

<script>
import AltaForm from '../components/Alta/AltaForm.vue'
// import Speaker from './Speaker.vue'

import Panel from "./../components/Panel/Panel.vue";

export default {
  components: {
    // AtencionDashboard,
    // Speaker,
    Panel,
    AltaForm,
  },

  data() {
    return {
      paciente: {
        IdPaciente: "72155",
        PrimerNombre: "ROMEL",
      },
    };
  },

  mounted() {
    // this.getData()

    this.$nextTick(() => {
        this.$refs.AltaForm.openForm(423490)
    })

  },

  methods: {
    async getData(){
         try {
            const {data} = await axios.get('/repo/main/maestras')
            console.log(data)
        } catch (error) {
            this.$toast('error', error.message)
        }
    }
  },
};
</script>
