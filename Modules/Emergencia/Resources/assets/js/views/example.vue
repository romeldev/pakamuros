<template>
    <v-card class="mt-3 pa-3 mx-auto" width="500" outlined  >
        <!-- <v-btn @click="openAlta()">Alta</v-btn>
        <AltaForm ref="AltaForm"/> -->

        <v-btn @click="openNewInterconsulta()">New Interconsulta</v-btn>

        <InterconsultaSolicitud ref="InterconsultaSolicitud" />
    </v-card>
</template>

<script>

import AltaForm from '../components/Alta/AltaForm.vue'

import InterconsultaSolicitud from '@/components/InterconsultaSolicitud/InterconsultaSolicitudForm.vue'

export default {
    components: {
        AltaForm,
        InterconsultaSolicitud,
    },

    data() {
        return {

        }
    },

    async mounted() {
        this.$nextTick(() => {
            // this.$refs.AltaForm.openForm(423491) // atencion con muchos epísodios

            // this.$refs.AltaForm.openForm(423002) // CUENTA PARTICULAR
            // this.$refs.AltaForm.openForm(423487)
            // this.$refs.AltaForm.openForm(424562)

            this.openNewInterconsulta()
        })
    },

    methods: {


        openNewInterconsulta() {
            this.$refs.InterconsultaSolicitud.openForm({
                action: 'create',
                item: {
                    IdAtencion: 423475,
                    IdEvolucion: 59,
                    IdPaciente: 53531,
                    IdServicio: 1359
                }
            })
        },

        // ordenar un listado de objetos llamado "personas" por el atributo "nombre"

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
