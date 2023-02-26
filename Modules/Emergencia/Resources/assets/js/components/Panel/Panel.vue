<template>
    <v-card flat>
        <v-card-subtitle class="info white--text" dark>
            <v-row no-gutters>
                <v-col cols="12" class="d-flex">
                    {{ menu.text }}
                    <v-spacer/>

                    <v-btn icon dark
                        v-for="(menu, key) in menus"
                        :key="key"
                        :to="{name: menu.path }"
                        router
                        :title="menu.text"
                    >
                        <v-icon>{{menu.icon}}</v-icon>
                    </v-btn>
                </v-col>
                <v-col cols="12" sm="6">
                    <InfoLine :atencion="atencion" :paciente="paciente" :estanciaActual="estanciaActual" />
                </v-col>
                <v-col cols="12" sm="6">
                    <PanelEvolucion />
                </v-col>
            </v-row>
        </v-card-subtitle>
        <v-card-text class="max-heigth-scroll pt-3 pl-0">
            <router-view />
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState, mapGetters } from 'vuex'
import InfoLine from './InfoLine.vue'
import PanelEvolucion from './PanelEvolucion.vue'

export default {
    components: {
        InfoLine,
        PanelEvolucion,
    },
    data() {
        return {
            drawer: false,
            group: null,

            menus: [
                { text: 'FILIACION', path: 'emer.atencion.filiacion', icon: 'mdi-information-outline' },
                // { text: 'ADMISION', path: 'emer.atencion.admision', icon: 'mdi-file' },
                // { text: 'TRIAJE', path: 'emer.atencion.triaje', icon: 'mdi-stethoscope' },
                { text: 'CONSULTA RAPIDA', path: 'emer.atencion.consulta', icon: 'mdi-clipboard-text-outline' },
                { text: 'EVOLUCION', path: 'emer.atencion.evolucion', icon: 'mdi-chart-line-variant' },
                { text: 'DERIVACION', path: 'emer.atencion.derivacion', icon: 'mdi-swap-horizontal' },
                // { text: 'ENFERMERIA', path: 'emer.atencion.enfermeria', icon: 'mdi-bed' },
                // { text: 'ALTA', path: 'emer.atencion.alta', icon: 'mdi-handshake' },
            ],

            evolucion: {},

            toggle_exclusive: null,
            evoMenus: [
                { text: 'Info', href: 'tab-datos', icon: 'mdi-information' },
                { text: 'Diagnosticos', href: 'tab-diagnosticos', icon: 'mdi-file' },
                { text: 'Prescripcion', href: 'tab-prescripciones', icon: 'mdi-prescription' },
                { text: 'Dietas', href: 'tab-dietas', icon: 'mdi-food' },
                { text: 'Medicamentos', href: 'tab-medicamentos', icon: 'mdi-pill' },
                { text: 'Apoyo Diagnostico', href: 'tab-procedimientos', icon: 'mdi-file-move-outline' },
                { text: 'Interconsultas', href: 'tab-interconsultas', icon: 'mdi-handshake' },
            ],
        }
    },

    computed: {
        menu() {
            return this.menus.find(x => x.path == this.$route.name) || {}
        },

        ...mapState({
            atencion: (state) => state.emergencia.atencion.atencion,
            paciente: (state) => state.emergencia.atencion.paciente,
        }),

        ...mapGetters({
            estanciaActual: 'emergencia/atencion/GET_ESTANCIA_ACTUAL',
        }),
    },
    watch: {
        group () {
            this.drawer = false
        },
    },
}
</script>

<style>
    .max-heigth {
        height: calc(100vh - 80px);
    }

    .max-heigth-scroll {
        height: calc(100vh - 80px - 64px - 50px);
        overflow-y: scroll;
    }
</style>
