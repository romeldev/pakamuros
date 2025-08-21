<template>
    <v-card flat class="elevation-0 overflow-hidden" tile>
        <v-card-subtitle class="enfermeria white--text" dark>
            <!-- Layout unificado -->
            <v-row no-gutters>
                <!-- Contenido para todos los breakpoints -->
                <template v-if="$vuetify.breakpoint.xsOnly">
                    <v-col cols="12">
                        <div class="d-flex align-center">
                            <v-btn icon small class="mr-2" dark title="Volver a ATENCIONES"
                                @click="$router.push('/spa/enfermeria/atenciones')">
                                <v-icon>mdi-arrow-left-bold</v-icon>
                            </v-btn>
                            <v-chip small label color="white" class="font-weight-bold">
                                <v-icon left>mdi-cash</v-icon>{{ atencion.IdCuenta }}
                            </v-chip>
                        </div>
                    </v-col>
                    <v-col cols="12">
                        <v-chip v-if="estancia?.Cama?.Codigo" small class="ml-2"
                            :color="estancia.Cama.Estado?.Color || 'orange'" dark>
                            <v-icon left>mdi-bed</v-icon>
                            <b>{{ estancia.Cama.Codigo.trim() }}</b>
                        </v-chip>
                    </v-col>
                    <v-col cols="12" class="d-flex justify-center align-center">
                        <menu-buttons :menus="menus" @goAtencionMed="goAtencionMed" />
                    </v-col>
                    <v-col cols="12">
                        <paciente-info :paciente="paciente" :descripcion="descripcionPaciente" />
                    </v-col>



                </template>

                <template v-else-if="$vuetify.breakpoint.smOnly">
                    <v-col cols="12" class="d-flex align-center">
                        <v-btn icon small class="mr-2" dark title="Volver a ATENCIONES"
                            @click="$router.push('/spa/enfermeria/atenciones')">
                            <v-icon>mdi-arrow-left-bold</v-icon>
                        </v-btn>
                        <v-chip small label color="white" class="font-weight-bold mr-2">
                            <v-icon left>mdi-cash</v-icon>{{ atencion.IdCuenta }}
                        </v-chip>
                        <v-spacer></v-spacer>
                        <v-col cols="12">
                            <v-chip v-if="estancia?.Cama?.Codigo" small class="ml-2"
                                :color="estancia.Cama.Estado?.Color || 'orange'" dark>
                                <v-icon left>mdi-bed</v-icon>
                                <b>{{ estancia.Cama.Codigo.trim() }}</b>
                            </v-chip>
                        </v-col>
                        <menu-buttons :menus="menus" @goAtencionMed="goAtencionMed" />
                    </v-col>
                    <v-col cols="12">
                        <paciente-info :paciente="paciente" :descripcion="descripcionPaciente" />
                    </v-col>

                </template>

                <template v-else-if="$vuetify.breakpoint.mdAndUp">
                    <v-col cols="12" class="d-flex align-center">
                        <v-btn icon small class="mr-2" dark title="Volver a ATENCIONES"
                            @click="$router.push('/spa/enfermeria/atenciones')">
                            <v-icon>mdi-arrow-left-bold</v-icon>
                        </v-btn>
                        <v-chip small label color="white" class="font-weight-bold mr-2">
                            <v-icon left>mdi-cash</v-icon>{{ atencion.IdCuenta }}
                        </v-chip>

                        <paciente-info :paciente="paciente" :descripcion="descripcionPaciente" />
                        <v-chip v-if="estancia?.Cama?.Codigo" small class="ml-2"
                            :color="estancia.Cama.Estado?.Color || 'orange'" dark>
                            <v-icon left>mdi-bed</v-icon>
                            <b>{{ estancia.Cama.Codigo.trim() }}</b>
                        </v-chip>
                        <v-spacer />
                        <menu-buttons :menus="menus" @goAtencionMed="goAtencionMed" />



                    </v-col>
                </template>
            </v-row>
        </v-card-subtitle>

        <v-card-text style="overflow-y: auto; height: calc(100% - 24px);">
            <router-view class="pt-3" />
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState, mapGetters } from 'vuex'
export default {
    data: () => ({
        drawer: false,
        group: null,

        menus: [
            { text: 'SIGNOS VITALES', path: 'enfermeria.atencion.signos', icon: 'mdi-heart-pulse' },
            { text: 'NOTAS DE ENFERMERÍA', path: 'enfermeria.atencion.notas', icon: 'mdi-clipboard-edit-outline' },
            { text: 'BALANCE HÍDRICO', path: 'enfermeria.atencion.balance-hidrico', icon: 'mdi-scale-balance' },
            { text: 'KARDEX', path: 'enfermeria.atencion.kardex', icon: 'mdi-table' },

            { text: 'ESCALAS', path: 'enfermeria.atencion.escala-detalle', icon: 'mdi-ruler' },
            //{ text: 'DISP. MÉDICOS', path: 'enfermeria.atencion.dispositivos-medicos', icon: 'mdi-medical-bag' },
            // { text: 'GESTIÓN CAMAS', path: 'enfermeria.atencion.gestioncamas', icon: 'notranslate mdi mdi-bed theme--light' },
            // { text: 'KARDEX', path: 'externa.atencion.kardex', icon: 'mdi-table' },
            // { text: 'INSUMOS', path: 'enfermeria.atencion.insumos', icon: 'mdi-file-document-arrow-right-outline' },
            // { text: 'OTROS1', path: 'externa.atencion.interconsultas', icon: 'mdi-cube' },
            // { text: 'OTROS2', path: 'externa.atencion.interconsultas', icon: 'mdi-cube' },
        ],
    }),

    components: {
        'menu-buttons': {
            props: ['menus'],
            template: `
                <div class="d-flex align-center">
                    <template v-for="(menu, key) in menus">
                        <v-tooltip bottom :key="key">
                            <template v-slot:activator="{ on, attrs }">
                                <v-btn class="ma-0"
                                    fab dark
                                    icon small
                                    v-bind="attrs"
                                    v-on="on"
                                    :to="{ name: menu.path }"
                                >
                                    <v-icon>{{ menu.icon }}</v-icon>
                                </v-btn>
                            </template>
                            <span>{{ menu.text }}</span>
                        </v-tooltip>
                    </template>
                    
                    <v-tooltip bottom>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon v-bind="attrs" v-on="on" @click="$emit('goAtencionMed')">
                                <v-avatar size="32">
                                    <img src="/img/icon/medico.png">
                                </v-avatar>
                            </v-btn>
                        </template>
                        <span>Ir a la atención médica</span>
                    </v-tooltip>
                </div>
            `
        },
        'paciente-info': {
            props: ['paciente', 'descripcion'],
            template: `
                <span class="d-flex align-center">
                    <v-avatar color="white" size="28" title="Masculino" v-if="paciente.IdTipoSexo==1">
                        <v-icon dark color="blue">mdi-face-man</v-icon>
                    </v-avatar>
                    <v-avatar color="white" size="28" title="Femenino" v-else>
                        <v-icon dark color="pink">mdi-face-woman</v-icon>
                    </v-avatar> 
                    &nbsp;{{ descripcion }}
                </span>
            `
        }
    },

    watch: {
        group() {
            this.drawer = false
        },
    },
    mounted() {
        console.log("🛏️ Estancia actual:", this.estancia);
    },

    computed: {
        ...mapState({
            atencion: (state) => state.enfermeria.atencion.atencion,
            paciente: (state) => state.enfermeria.atencion.paciente,
        }),

        ...mapGetters({
            estancia: 'enfermeria/atencion/GET_ESTANCIA_ACTUAL',
        }),

        descripcionPaciente() {
            let descripcion = '';
            if (this.paciente.ApellidosNombres) descripcion += this.paciente.ApellidosNombres;
            if (this.paciente.FechaNacimiento) descripcion += ` (${this.paciente.edadEscalaTexto} - ${this.atencion.TipoFinanciamiento}) `;

            if (this.estancia.Secuencia >= 0) descripcion += `(${this.estancia.Servicio})`

            return descripcion
        },

        _sizeBarMain() {
            return this.$vuetify.breakpoint.smAndDown ? 56 : 64
        },

        _sizeBarEnf() {
            return this.$vuetify.breakpoint.smAndDown ? 56 : 64
        },

        _heightCard() {
            return `height: calc(100vh - ${this._sizeBarMain}px - ${this._sizeBarEnf}px)`
        }
    },

    methods: {
        goAtencionMed() {
            if (this.estancia?.Recibido) window.open(`/spa/emergencia/atencion/${this.atencion.IdAtencion}`, '_blank')
            else this.$toast('info', 'El Paciente todavía no ha sido recibido en el servicio')
        },
    },
}
</script>

<style>
/* Mantener tus estilos existentes */
</style>