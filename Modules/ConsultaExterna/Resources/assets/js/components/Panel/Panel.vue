<template>
    <v-card tile>
        <!-- Atencion: {{ atencion.IdAtencion }} <br>
        IdFua: {{ atencion.IdFua }} <br>
        IdEstadoFua: {{ atencion.IdEstadoFua }} <br>
        FechaIngreso: {{ atencion.FechaHoraIngreso }} <br>
        AteEditable: {{ ateCeEditable }} <br> -->
        <v-card-subtitle class="externa white--text" dark>
            <v-row no-gutters>
                <v-col cols="12" class="d-flex align-center justify-center">
                    <v-btn icon small class="mr-2" dark title="Volver" @click="$router.go(-1)">
                        <v-icon>mdi-arrow-left-bold</v-icon>
                    </v-btn>

                     <v-chip class="mr-3" small
                        color="white"
                        label
                        title="Cuenta"
                    >
                        <v-icon left>
                            mdi-cash
                        </v-icon>
                        <b>{{atencion.IdCuenta}}</b>
                    </v-chip>

                    <!-- <v-icon dark color="white">{{ paciente.IdTipoSexo==1? 'mdi-face-man': 'mdi-face-woman' }}</v-icon> -->
                    <template v-if="isScreenWide">
                        <v-avatar color="white" size="28" title="Masculino" v-if="paciente.IdTipoSexo==1">
                        <v-icon dark color="blue">
                            <!-- mdi-gender-male -->
                            mdi-face-man
                        </v-icon>
                    </v-avatar>
                    <v-avatar color="white" size="28" title="Femenino" v-else>
                        <v-icon dark color="pink">
                            <!-- mdi-gender-female -->
                            mdi-face-woman
                        </v-icon>
                    </v-avatar>
                    </template>
                    <template v-if="isScreenWide">
                        <span class="ml-1 mr-1 mt-1">{{ `${apellidosNombres} (${paciente.edadEscalaTexto} - 
                            ${atencion.TipoFinanciamiento}) (${atencion.ServicioIngreso})` }}</span>
                        
                    </template>
                    <v-spacer></v-spacer>
                    <Antecedentes :IdAtencion="atencion.IdAtencion" ref="Antecedentes" />
                    <HistorialAnato :IdAtencion="atencion.IdAtencion" :paciente="paciente" :Atencion="atencion" ref="HistorialAnato" />
                    <Historial :IdAtencion="atencion.IdAtencion" ref="Historial" />
                    <Laboratorio :IdAtencion="atencion.IdAtencion" ref="Laboratorio" />
                    <ImagenesPaciente :DocPaciente="paciente.NroDocumento" ref="imagenes" />
                </v-col>
                <template v-if="!isScreenWide">
                    <v-col cols="12" class="mr-2">
                        <v-avatar color="white" size="28" title="Masculino" v-if="paciente.IdTipoSexo==1">
                        <v-icon dark color="blue">
                            <!-- mdi-gender-male -->
                            mdi-face-man
                        </v-icon>
                    </v-avatar>
                    <v-avatar color="white" size="28" title="Femenino" v-else>
                        <v-icon dark color="pink">
                            <!-- mdi-gender-female -->
                            mdi-face-woman
                        </v-icon>
                    </v-avatar>
                        <span>{{ `${apellidosNombres} (${paciente.edadEscalaTexto} - 
                            ${atencion.TipoFinanciamiento}) (${atencion.ServicioIngreso})` }}</span>
                    </v-col>
                </template>
            </v-row>
        </v-card-subtitle>

        <TriajeCe :triaje="atencion.Triaje" />
        <v-bottom-navigation dense
            v-model="btnNav"
            color="primary"
        >
            <template v-for="(menu, key ) in menus">
                <v-btn v-if="$vuetify.breakpoint.mdAndUp" :key="`btn-${key}`"
                    @click="navigateTo(menu.path)"
                    :disabled="canNavCe===false"
                >
                    <span v-if="$vuetify.breakpoint.mdAndUp">{{ menu.text }}</span>
                    <v-icon>{{ menu.icon }}</v-icon>
                </v-btn>

                <v-tooltip :key="`tooltop-${key}`" bottom v-else>
                    <template v-slot:activator="{ on, attrs }">
                        <v-btn style="min-width: 40px;"
                            v-bind="attrs"
                            v-on="on"
                            @click="navigateTo(menu.path)"
                        >
                            <v-icon>{{ menu.icon }}</v-icon>
                        </v-btn>
                    </template>
                    <span>{{menu.text}}</span>
                </v-tooltip>
            </template>

        </v-bottom-navigation>

        <v-card-text>
            <v-alert dense border="left" type="error" v-if="atencionFechaExacta && !fechaActualIgualFechaIngreso &&!tieneAlta">
                El sistema esta configurado para atender solo en la fecha citada  <b>({{ $moment(atencion.FechaHoraIngreso).format('DD/MM/YYYY') }})</b>
            </v-alert>
            <router-view />
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'
import InfoLine from './InfoLine.vue'
import TriajeCe from './TriajeCe.vue'
import Historial from './../Consulta/Historial.vue'
import atencion from '../../../../../../Emergencia/Resources/assets/js/store/atencion';
import Laboratorio from '../../../../../../Emergencia/Resources/assets/js/components/Panel/LaboratorioList.vue';
import ImagenesPaciente from '@moduleImagenologia/components/ImagenesPaciente.vue'
import HistorialAnato from '@moduleAnatoPato/components/Resultados/HistorialAnatomiaPatologica.vue'
import Antecedentes from '../../components/Antecedentes/Antecedentes.vue'

export default {
    components: {
        InfoLine,
        TriajeCe,
        Historial,
        Laboratorio,
        ImagenesPaciente,
        HistorialAnato,
        Antecedentes
    },
    data() {
        return {
            btnNav: null,
            drawer: false,
            group: null,

            menus: [
                { text: 'Filiación', path: 'externa.atencion.filiacion', icon: 'mdi-card-account-details-outline' },
                { text: 'Consulta', path: 'externa.atencion.consulta', icon: 'mdi-clipboard-text-outline' },
                { text: 'Diagnósticos', path: 'externa.atencion.diagnosticos', icon: 'mdi-loupe' },
                { text: 'Procedimientos', path: 'externa.atencion.procedimientos', icon: 'mdi-hammer-screwdriver' },
                { text: 'Órdenes/Solicitudes', path: 'externa.atencion.ordenes', icon: 'mdi-file-sign' },
                { text: 'Odonto', path: 'externa.atencion.odonto', icon: 'mdi-tooth-outline' },
                { text: 'Egreso', path: 'externa.atencion.egreso', icon: 'mdi-door-open' },
                // { text: 'Historial', path: 'externa.atencion.historial', icon: 'mdi-history' },
                { text: 'Impresión', path: 'externa.atencion.printer', icon: 'mdi-printer' },
            ],
        }
    },

    mounted() {
        const menuIndex = this.menus.findIndex((menu) => menu.path === this.$router.currentRoute.name)
        if (!this.atencion.UsaModuloOdontologico) {
            this.menus = this.menus.filter((menu) => menu.path !== 'externa.atencion.odonto')
        }
        this.btnNav = menuIndex || 0
        // console.log({
        //     'tieneAlta': this.tieneAlta,
        //     'fechaActualIgualFechaIngreso': this.fechaActualIgualFechaIngreso,
        //     'atencionFechaExacta': this.atencionFechaExacta,
        // })
    },
    methods: {
        navigateTo(path) {
            // Obtén la ruta actual
            const currentRoute = this.$router.currentRoute
            // Comprueba si la ruta a la que intentas navegar es diferente de la ruta actual
            if (currentRoute.name !== path) {
                // Utiliza router.replace en lugar de router.push
                this.$router.replace({ name: path })
            }
        },
    },

    computed: {
        ...mapState({
            canNavCe: (state) => state.externa.atencion.canNavCe,
            atencion: (state) => state.externa.atencion.atencion,
            paciente: (state) => state.externa.atencion.paciente,
            atencionFechaExacta: (state) => state.system.config.AtencionCeFechaExacta=='1',
        }),


        apellidosNombres() {
            let text = this.paciente.ApellidoPaterno
            if(this.paciente.ApellidoMaterno) {
                text += ` ${this.paciente.ApellidoMaterno}`
            }
            if(this.paciente.PrimerNombre) {
                text += ` ${this.paciente.PrimerNombre}`
            }
            if(this.paciente.SegundoNombre) {
                text += ` ${this.paciente.SegundoNombre}`
            }
            return text
        },
        isScreenWide() {
            return this.$vuetify.breakpoint.width >= 850;
        },
        tieneAlta() {
            return this.atencion.FechaHoraEgreso!=null
        },

        fechaActualIgualFechaIngreso() {
            return this.$moment().format('DD/MM/YYYY') == this.$moment(this.atencion.FechaHoraIngreso).format('DD/MM/YYYY')
        },

        ateEditable() {
            return 'se puede editar'
        }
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
