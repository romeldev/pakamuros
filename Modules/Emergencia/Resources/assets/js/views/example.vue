<template>
    <v-card class="mt-3 pa-3 mx-auto" width="500" outlined  >
        <BuscadorExamen class="mx-auto"
            :IdPuntoCarga="5"
            :IdFarmacia="8"
            :IdTipoFinanciamiento="1"
        />

        <br>

        <BuscadorExamen class="mx-auto"
            :IdPuntoCarga="2"
            :IdTipoFinanciamiento="2"
        />
        <!-- <AltaForm ref="AltaForm" /> -->
    </v-card>
</template>

<script>
import AltaForm from '../components/Alta/AltaForm.vue'

export default {
  components: {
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
    // this.$nextTick(() => {
    //     this.$refs.AltaForm.openForm(423490)
    // })
  },

  methods: {
    // async getData(){
    //      try {
    //         const {data} = await axios.get('/repo/main/maestras')
    //         console.log(data)
    //     } catch (error) {
    //         this.$toast('error', error.message)
    //     }
    // }
  },
};
</script>
