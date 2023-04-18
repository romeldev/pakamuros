<template>
    <v-card flat>
        <v-card-subtitle class="emergencia white--text" dark>
            <v-row no-gutters>
                <v-col cols="12" class="d-flex">

                     <v-chip class="mr-3"
                        color="white"
                        label
                        title="cuenta"
                    >
                        <v-icon left>
                            mdi-file-account
                        </v-icon>
                        {{atencion.IdCuenta}}
                    </v-chip>

                    <span class="pt-1">
                        <b>{{ menu.text }}</b>
                    </span>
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
                <v-col cols="12" md="6">
                    <InfoLine
                        :atencion="atencion"
                        :paciente="paciente"
                        :estanciaActual="estanciaActual"
                    />
                </v-col>
                <v-col cols="12" md="6">
                    <!-- <PanelEvolucion eager
                        ref="PanelEvolucion"
                        v-if="$route.name==='emer.atencion.evolucion'"
                    /> -->
                </v-col>
            </v-row>
        </v-card-subtitle>
        <v-card-text class="pt-3 px-0">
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
                { text: 'FILIACIÓN', path: 'emer.atencion.filiacion', icon: 'mdi-information-outline' },
                // { text: 'ADMISION', path: 'emer.atencion.admision', icon: 'mdi-file' },
                { text: 'TRIAJE', path: 'emer.atencion.triaje', icon: 'mdi-stethoscope' },
                // { text: 'CONSULTA RAPIDA', path: 'emer.atencion.consulta', icon: 'mdi-clipboard-text-outline' },
                // { text: 'EVOLUCIÓN', path: 'emer.atencion.evolucion', icon: 'mdi-chart-line-variant' },
                { text: 'EVOLUCIÓN', path: 'emer.atencion.evolucion', icon: 'mdi-clipboard-edit-outline' },
                { text: 'DERIVACION', path: 'emer.atencion.derivacion', icon: 'mdi-swap-horizontal' },
                // { text: 'ENFERMERIA', path: 'emer.atencion.enfermeria', icon: 'mdi-bed' },
                { text: 'ALTA MÉDICA', path: 'emer.atencion.alta', icon: 'mdi-door-open' },
            ],
        }
    },

    mounted() {
    },


    methods: {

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
