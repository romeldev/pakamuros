<template>
    <v-row>
        <v-col cols="12" sm="6" md="8">
            <SingosVitales :IdAtencion="atencion.IdAtencion" :Atencion="atencion" />
        </v-col>
        <v-col cols="12" sm="6" md="4">
            <Egresos24
                :IdAtencion="atencion.IdAtencion"
                :IdEstancia="estancia.IdEstancia"
                :Atencion="atencion"
            />
        </v-col>
    </v-row>
</template>

<script>
import SingosVitales from './../../components/SignoVital/Index.vue'
import Egresos24 from './../../components/Egreso24/Index.vue'

import {mapState} from 'vuex'

export default {
    components: {
        SingosVitales,
        Egresos24,
    },

    computed: {
        ...mapState({
            atencion: (state) => state.enfermeria.atencion.atencion,
            estancia: (state) => state.enfermeria.atencion.atencion?.EstanciaActual || {},
        }),
    },
}
</script>

<style>

</style>
