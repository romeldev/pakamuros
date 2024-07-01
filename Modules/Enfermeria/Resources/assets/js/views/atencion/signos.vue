<template>

    <v-card flat>
        <v-card-title>
            <v-btn-toggle
                borderless
                v-model="tab"
            >
                <v-btn value="sv">
                    <v-icon :left="!$vuetify.breakpoint.smAndDown">mdi-heart-pulse</v-icon>
                    <span class="hidden-sm-and-down">SIGNOS VITALES</span>
                </v-btn>

                <v-btn value="egresos24">
                    <v-icon :left="!$vuetify.breakpoint.smAndDown">mdi-water-minus</v-icon>
                    <span class="hidden-sm-and-down">EGRESOS 24H</span>

                </v-btn>

            </v-btn-toggle>
            
            <v-btn large depressed class="ml-5" @click="goGraficaSV()">
                <v-icon :left="!$vuetify.breakpoint.smAndDown">mdi-chart-line</v-icon>
                <span class="hidden-sm-and-down">Grafica</span>
            </v-btn>
        </v-card-title>
        <v-card-text>
            <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)"/>

            <SingosVitales v-show="tab === 'sv'"
                :IdAtencion="atencion.IdAtencion"
                :Atencion="atencion"
            />

            <Egresos24 v-show="tab === 'egresos24'"
                :IdAtencion="atencion.IdAtencion"
                :IdEstancia="estancia.IdEstancia"
                :Atencion="atencion"
            />
        </v-card-text>
    </v-card>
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

    data() {
        return {
            tab: 'sv',
        }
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
