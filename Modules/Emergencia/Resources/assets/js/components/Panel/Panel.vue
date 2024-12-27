<template>
    <v-card flat tile>
        <v-card-subtitle class="emergencia white--text" dark>
            <v-row no-gutters>
                <v-col cols="12" class="d-flex">

                     <v-chip class="mr-3"
                        color="white"
                        label
                        title="cuenta"
                    >
                        <v-icon left>mdi-cash</v-icon>
                        {{atencion.IdCuenta}}
                    </v-chip>

                    <span class="pt-1">
                        <b>{{ menu.text }}</b>
                    </span>


                    <!-- <span class="ml-3">
                        Alta: {{ ateEmTieneAlta }}
                    </span>
                    <span class="ml-3">
                        Evo(edit): {{ evoEmEditable }}
                    </span> -->

                    <v-spacer/>

                    <v-btn
                        icon
                        class="mr-2"
                        title="Ir a la atención de enfermería" 
                        @click="goAtencionEnf()"
                    >
                        <v-avatar size="32">
                            <img src="/img/icon/enfermera.png">
                        </v-avatar>
                    </v-btn>
                    
                    <Laboratorio ref="Laboratorio" />
                    <v-btn class="mr-2" rounded small @click="$refs.Visor.open(paciente.NroDocumento, atencion.dniMedico,atencion.tiempoAtencion)" depressed>
                        <v-icon left>mdi-eye</v-icon>
                        Laboratorio
                    </v-btn>

                    <template v-for="(menu, key) in menus">
                        <v-btn icon dark v-if="menu.path=='emer.atencion.evolucion'"
                            :key="key"
                            :to="defaultRouteEvolucion"
                            router
                            :title="menu.text"
                            :loading="navigationLoading"
                        >
                            <v-icon>{{menu.icon}}</v-icon>
                        </v-btn>

                        <v-btn icon dark v-else
                            :key="key"
                            :to="{name: menu.path}"
                            router
                            :title="menu.text"
                        >
                            <v-icon>{{menu.icon}}</v-icon>
                        </v-btn>
                    </template>
                </v-col>
                <v-col cols="12" md="6">
                    <InfoLine
                        :atencion="atencion"
                        :paciente="paciente"
                        :estanciaActual="estanciaActual"
                    />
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
import LaboratorioList from './../../components/Laboratorio/LaboratorioList.vue'

export default {
    components: {
        InfoLine,
        PanelEvolucion,
        LaboratorioList,
    },
    data() {
        return {
            drawer: false,
            group: null,

            menus: [
                // { text: 'LABORATORIO', path: 'emer.atencion.laboratorio', icon: 'mdi-flask' },
                { text: 'FILIACIÓN', path: 'emer.atencion.filiacion', icon: 'mdi-information-outline' },
                { text: 'EVOLUCIÓN', path: 'emer.atencion.evolucion', icon: 'mdi-clipboard-edit-outline' },
                { text: 'DERIVACION', path: 'emer.atencion.derivacion', icon: 'mdi-swap-horizontal' },
                { text: 'EGRESO', path: 'emer.atencion.egreso', icon: 'mdi-door-open' },
               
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
            estanciaActual: (state) => state.emergencia.atencion.estanciaActual,

            navigationLoading: state => state.config.navigationLoading,
            navigationIdEvolucion: state => state.config.navigationIdEvolucion,
        }),

        ...mapGetters({
            evolucionActual: 'emergencia/atencion/GET_EVOLUCION_ACTUAL',
        }),

        defaultRouteEvolucion() {
            const IdEvolucionActual = this.evolucionActual.IdEvolucion || 0
            return {
                name: `emer.atencion.evolucion.${IdEvolucionActual? 'consulta': 'blank'}`,
                params: {
                    IdEvolucion: IdEvolucionActual
                },
            }
        }
    },
    watch: {
        group () {
            this.drawer = false
        },
    },

    methods: {
        goAtencionEnf() {
            window.open(`/spa/enfermeria/atencion/${this.atencion.IdAtencion}`, '_blank')
        },
    }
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
