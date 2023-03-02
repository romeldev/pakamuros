<template>
    <v-card class="mt-3 pa-3 mx-auto" width="500" outlined  >
         <BuscadorExamen
            :TienePaquetes="true"
            :IdFarmacia="8"
            :IdPuntoCarga="5"
            :IdTipoFinanciamiento="2"
        />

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
            descripcion: null,

            IdDiagnostico: null,
        }
    },

    async mounted() {
        // this.$nextTick(() => {
        //     this.$refs.AltaForm.openForm(423490)
        // })

        const res = await this.$refs.dialog.open()

        console.log(res)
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
}
</script>
