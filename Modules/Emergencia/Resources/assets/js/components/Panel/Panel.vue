<template>
    <v-card flat tile>
        <v-card-subtitle class="emergencia white--text" dark>
            <v-row no-gutters>
                <v-col cols="12" v-if="$vuetify.breakpoint.xsOnly">
                    <v-btn icon small class="mr-2" dark title="Volver a ATENCIONES" @click="$router.push('/spa/emergencia/atenciones')">
                            <v-icon>mdi-arrow-left-bold</v-icon>
                        </v-btn>
                        <v-chip class="mr-2"
                            color="white" style="min-width: 90px;"
                            label small
                            title="Cuenta"
                        >
                            <v-icon left>mdi-cash</v-icon>
                            <b>{{atencion.IdCuenta}}</b>
                        </v-chip>
                </v-col>
                <v-col cols="12" class="d-flex justify-center align-center">
                    <template v-if="$vuetify.breakpoint.smAndUp">
                        <v-btn icon small class="mr-2" dark title="Volver a ATENCIONES" @click="$router.push('/spa/emergencia/atenciones')">
                            <v-icon>mdi-arrow-left-bold</v-icon>
                        </v-btn>
                        <v-chip class="mr-2"
                            color="white"
                            label small style="min-width: 90px;"
                            title="Cuenta"
                        >
                            <v-icon left>mdi-cash</v-icon>
                            <b>{{atencion.IdCuenta}}</b>
                        </v-chip>
                    </template>
                    <!-- <template v-if="$vuetify.breakpoint.smAndUp">
                        <b class="mr-2">{{ menu.text }}</b>
                    </template> -->
                    <template v-if="isScreenWide">
                        <InfoLine
                            :atencion="atencion"
                            :paciente="paciente"
                            :estanciaActual="estanciaActual"
                        />
                    </template>

                    <!-- <span class="ml-3">
                        Alta: {{ ateEmTieneAlta }}
                    </span>
                    <span class="ml-3">
                        Evo(edit): {{ evoEmEditable }}
                    </span> -->

                    <template v-if="$vuetify.breakpoint.smAndUp">
                        <v-spacer/>
                    </template>
                    <HistorialCirujano :IdAtencion="atencion.IdAtencion"  ref="HistorialCirujano" /> 
                    <HistorialAnato :IdAtencion="atencion.IdAtencion" :paciente="paciente" ref="HistorialAnato" />
                    <Historial :IdAtencion="atencion.IdAtencion" ref="Historial" />
                    <Laboratorio :IdAtencion="atencion.IdAtencion" ref="Laboratorio" />
                    <ImagenesPaciente :DocPaciente="paciente.NroDocumento" ref="imagenes" />


                    <v-btn
                        icon
                        class="mr-1 ml-2"
                        title="IR A ATENCIÓN DE ENFERMERÍA"
                        @click="goAtencionEnf()"
                    >
                        <v-avatar size="30">
                            <img src="/img/icon/enfermera.png">
                        </v-avatar>
                    </v-btn>
                    <!-- <v-btn
                        icon
                        class="mr-2"
                        title="Ir a ANATOMPIA PATOLÓGICA"
                        @click="goAtencionAnato()"
                    >
                        <v-avatar size="32">
                            <img src="/anato/micro.png">
                        </v-avatar>
                    </v-btn> -->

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
                <v-col cols="12" v-if="!isScreenWide">
                    <InfoLine
                        :atencion="atencion"
                        :paciente="paciente"
                        :estanciaActual="estanciaActual"
                    />
                </v-col>
            </v-row>
        </v-card-subtitle>
        <v-card-text class="pt-3">
            <router-view />
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState, mapGetters } from 'vuex'
import InfoLine from './InfoLine.vue'
import PanelEvolucion from './PanelEvolucion.vue'
import Laboratorio from './LaboratorioList.vue'
import Historial from '../../../../../../ConsultaExterna/Resources/assets/js/components/Consulta/Historial.vue'
import ImagenesPaciente from '@moduleImagenologia/components/ImagenesPaciente.vue'
import HistorialAnato from '@moduleAnatoPato/components/Resultados/HistorialAnatomiaPatologica.vue'
import HistorialCirujano from '../../../../../../CentroQuirurgico/Resources/assets/js/views/atencion/historial.vue'
//import HistorialCirujano from '../../../../../../CentroQuirurgico/Resources/assets/js/components/Historial/Index.vue'

export default {
    components: {
        InfoLine,
        PanelEvolucion,
        Historial,
        Laboratorio,
        ImagenesPaciente,
        HistorialAnato,
        HistorialCirujano
    },
    data() {
        return {
            drawer: false,
            group: null,

            menus: [
                { text: 'FILIACIÓN', path: 'emer.atencion.filiacion', icon: 'mdi-information-outline' },
                { text: 'EVOLUCIÓN', path: 'emer.atencion.evolucion', icon: 'mdi-clipboard-edit-outline' },
                { text: 'DERIVACIÓN', path: 'emer.atencion.derivacion', icon: 'mdi-swap-horizontal' },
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
        isScreenWide() {
            return this.$vuetify.breakpoint.width >= 960;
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
        goAtencionAnato() {
            window.open(`/spa/anatopatologia/atencion/${this.atencion.IdAtencion}`, '_blank')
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
