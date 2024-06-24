<template>
    <v-row>
        <v-col cols="12" class="pb-0">
            <v-btn x-small color="orange" class="mt-2" dark @click="goGraficaSV()">Hoja gráfica de signos vitales de efermería</v-btn>
        </v-col>
        <v-col cols="12">
            <SingosVitales :IdAtencion="atencion.IdAtencion" :Atencion="atencion" />
        </v-col>
        <v-col cols="12">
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

    methods: {
        goGraficaSV() {
            const path = '/enfermeria/grafica-sv?IdAtencion='+this.atencion.IdAtencion
            window.open(path, '_blank')
        },
    }
}
</script>

<style>

</style>
