
<template>
    <v-card flat class="elevation-0 overflow-hidden" style="height: calc(100vh - 76px)" tile>
        <v-card-subtitle class="anatoPato white--text" dark>
            <!-- Layout unificado -->
            <v-row no-gutters>
                <v-col cols="12" class="d-flex align-center justify-center">
            <v-btn icon small class="mr-2" dark title="Volver a ATENCIONES" @click="$router.push('/spa/anatopatologia/atenciones')">
                <v-icon>mdi-arrow-left-bold</v-icon>
            </v-btn>

            <!-- <v-toolbar-title>ENFERMERIA</v-toolbar-title> -->
                    <v-chip small label color="white" class="font-weight-bold mr-2"><v-icon left>mdi-cash</v-icon>{{
                                atencion.IdCuenta
                                }}</v-chip>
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
            <span class="ml-1 ">{{ descripcionPaciente }}</span>
            </template>

            <v-spacer></v-spacer>

            <!-- size tab app: {{  _heightCard  }} -->

            <!-- <v-btn icon title="Ir a la atención médica"  @click="goAtencionMed()">
                <v-avatar size="32">
                    <img src="/img/icon/doctor.png">
                </v-avatar>
            </v-btn> -->
            <HistorialAnato :IdAtencion="atencion.IdAtencion" :paciente="paciente" :Atencion="atencion" ref="HistorialAnato" />
                </v-col>
                <v-col cols="12" v-if="!isScreenWide">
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
            <span class="ml-1 font-weight-bold">{{ descripcionPaciente }}</span>
                </v-col>
        </v-row>
        </v-card-subtitle>
        <v-card-text style="overflow-y: auto; height: calc(100% - 24px);">
            <router-view />
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState, mapGetters } from 'vuex'
import HistorialAnato from '../Resultados/HistorialAnatomiaPatologica.vue';
export default {
    components: {
        HistorialAnato,
    },
    data: () => ({
        drawer: false,
        group: null,

        menus: [
            { text: 'SOLICITUDES', path: 'anatopatologia.atencion.solicitudes', icon: 'mdi-file-document-arrow-right' },
            { text: 'NOTAS ENFERMERIA', path: 'anatopatologia.atencion.procesamientos', icon: 'mdi-tools' },
            { text: 'BALANCE HIDRICO', path: 'anatopatologia.atencion.resultados', icon: 'mdi-file-sign' },
        ],
    }),

    watch: {
        group () {
            this.drawer = false
        },
    },

    computed: {
        ...mapState({
            atencion: (state) => state.anatopatologia.atencion.atencion,
            paciente: (state) => state.anatopatologia.atencion.paciente,
        }),
        isScreenWide() {
            return this.$vuetify.breakpoint.width >= 750;
        },

        ...mapGetters({
            estancia: 'anatopatologia/atencion/GET_ESTANCIA_ACTUAL',
        }),


        descripcionPaciente() {
            let descripcion = '';
            if (this.paciente.ApellidosNombres) descripcion += this.paciente.ApellidosNombres;
            if (this.paciente.FechaNacimiento) descripcion += ` (${this.paciente.edadEscalaTexto} - ${this.atencion.TipoFinanciamiento})`;

            if(this.estancia.Secuencia>=0){
                descripcion += ` (${this.estancia.Servicio})`
            }else if (this.atencion && this.atencion.ServicioIngreso) {
                // Si no hay estancia, usamos el servicio de ingreso de la atención
                descripcion += ` (${this.atencion.ServicioIngreso})`;
            }
            return descripcion
        },

        _sizeBarMain() {
            return this.$vuetify.breakpoint.smAndDown? 56: 64
        },

        _sizeBarEnf() {
            return this.$vuetify.breakpoint.smAndDown? 56: 64
        },

        _heightCard() {
            return `height: calc(100vh - ${this._sizeBarMain}px - ${this._sizeBarEnf}px)`
        }
    },

    methods: {
        edadEnAnios(fecha) {
            let nacimiento = this.$moment(fecha);
            let hoy = this.$moment();
            let edad = hoy.diff(nacimiento, 'years');
            return edad + ' años';
        },

        // goAtencionMed() {
        //     window.open(`/spa/emergencia/atencion/${this.atencion.IdAtencion}`, '_blank')
        // },
    },
}
</script>

<style>

</style>
