<template>
    <v-card flat class="elevation-0 overflow-hidden" tile>
        <v-card-subtitle class="obstetricia white--text" dark>
            <!-- Layout unificado -->
            <v-row no-gutters>
                <template v-if="$vuetify.breakpoint.xsOnly">
                    <v-col cols="12">
                        <div class="d-flex align-center">
                            <v-btn icon small class="mr-2" dark title="Volver a ATENCIONES"
                                @click="$router.push('/spa/obstetricia/atenciones')">
                                <v-icon>mdi-arrow-left-bold</v-icon>
                            </v-btn>

                            <!-- <v-toolbar-title>ENFERMERIA</v-toolbar-title> -->

                            <v-chip small label color="white" class="font-weight-bold"><v-icon left>mdi-cash</v-icon>{{
                                atencion.IdCuenta
                                }}</v-chip>
                            <!-- <template v-if="$vuetify.breakpoint.smAndUp"> -->
                            <v-avatar color="white" size="28" title="Masculino" v-if="paciente.IdTipoSexo == 1">
                                <v-icon dark color="blue">
                                    mdi-face-man
                                </v-icon>
                            </v-avatar>
                            <v-avatar color="white" size="28" title="Femenino" v-else>
                                <v-icon dark color="pink">
                                    mdi-face-woman
                                </v-icon>
                            </v-avatar>
                            <span class="ml-2 ">{{ apellidosNombres }} ({{ paciente.edadEscalaTexto }} -
                                {{ atencion.TipoFinanciamiento }}) ({{ atencion.ServicioIngreso }}) </span>
                                <v-chip v-if="estancia?.Cama?.Codigo" small class="ml-2"
                                    :color="estancia.Cama.Estado?.Color || 'orange'" dark>
                                    <v-icon left>mdi-bed</v-icon>
                                    <b>{{ estancia.Cama.Codigo.trim() }}</b>
                                </v-chip>

                            <v-spacer></v-spacer>
                            <Historial :IdAtencion="atencion.IdAtencion" ref="Historial" />
                            <menu-buttons :menus="menus" @goAtencionMed="goAtencionMed" />

                            <!-- </template> -->
                        </div>
                    </v-col>
                </template>
                <template v-else-if="$vuetify.breakpoint.smOnly">
                    <v-col cols="12">
                        <div class="d-flex align-center">
                            <v-btn icon small class="mr-1" dark title="Volver a ATENCIONES"
                                @click="$router.push('/spa/obstetricia/atenciones')">
                                <v-icon>mdi-arrow-left-bold</v-icon>
                            </v-btn>

                            <!-- <v-toolbar-title>ENFERMERIA</v-toolbar-title> -->

                            <v-chip small label color="white" class="font-weight-bold; mr-2"
                                style=" font-weight: bold;"><v-icon left>mdi-cash</v-icon>{{ atencion.IdCuenta
                                }}</v-chip>
                            <!-- <template v-if="$vuetify.breakpoint.smAndUp"> -->
                            <v-avatar color="white" size="28" title="Masculino" v-if="paciente.IdTipoSexo == 1">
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
                            <span class="ml-2 ">{{ apellidosNombres }} ({{ paciente.edadEscalaTexto }} -
                                {{ atencion.TipoFinanciamiento }}) ({{ atencion.ServicioIngreso }}) </span>
                                <v-chip v-if="estancia?.Cama?.Codigo" small class="ml-2"
                                    :color="estancia.Cama.Estado?.Color || 'orange'" dark>
                                    <v-icon left>mdi-bed</v-icon>
                                    <b>{{ estancia.Cama.Codigo.trim() }}</b>
                                </v-chip>

                            <v-spacer></v-spacer>
                            <Historial :IdAtencion="atencion.IdAtencion" ref="Historial" />
                            <menu-buttons :menus="menus" @goAtencionMed="goAtencionMed" />

                            <!-- </template> -->
                        </div>
                    </v-col>
                </template>
                <template v-else-if="$vuetify.breakpoint.mdAndUp">
                    <v-col cols="12">
                        <div class="d-flex align-center">
                            <v-btn icon small class="mr-1" dark title="Volver a ATENCIONES"
                                @click="$router.push('/spa/obstetricia/atenciones')">
                                <v-icon>mdi-arrow-left-bold</v-icon>
                            </v-btn>

                            <!-- <v-toolbar-title>ENFERMERIA</v-toolbar-title> -->

                            <v-chip small label color="white" class="font-weight-bold; mr-2"
                                style=" font-weight: bold;"><v-icon left>mdi-cash</v-icon>{{ atencion.IdCuenta
                                }}</v-chip>
                            <!-- <template v-if="$vuetify.breakpoint.smAndUp"> -->
                            <v-avatar color="white" size="28" title="Masculino" v-if="paciente.IdTipoSexo == 1">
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
                            <span class="ml-2 ">{{ apellidosNombres }} ({{ paciente.edadEscalaTexto }} -
                                {{ atencion.TipoFinanciamiento }}) ({{ atencion.ServicioIngreso }}) </span>
                                <v-chip v-if="estancia?.Cama?.Codigo" small class="ml-2"
                                    :color="estancia.Cama.Estado?.Color || 'orange'" dark>
                                    <v-icon left>mdi-bed</v-icon>
                                    <b>{{ estancia.Cama.Codigo.trim() }}</b>
                                </v-chip>

                            <v-spacer></v-spacer>
                            <Historial :IdAtencion="atencion.IdAtencion" ref="Historial" />
                            <menu-buttons :menus="menus" @goAtencionMed="goAtencionMed" />

                            <!-- </template> -->
                        </div>
                    </v-col>
                </template>
            </v-row>
        </v-card-subtitle>
        <!-- <v-app-bar color="obstetricia accent-0" dark height="70px">
            <v-btn icon small class="mr-2" dark title="Volver a ATENCIONES"
                @click="$router.push('/spa/obstetricia/atenciones')">
                <v-icon>mdi-arrow-left-bold</v-icon>
            </v-btn>
            <v-chip small label color="white" class="font-weight-bold; mr-2" style=" font-weight: bold;"><v-icon left>mdi-cash</v-icon>{{ atencion.IdCuenta }}</v-chip>
            <paciente-info :paciente="paciente" :descripcion="descripcionPaciente" />
            <v-spacer></v-spacer>
            <Historial :IdAtencion="atencion.IdAtencion" ref="Historial" />
            <menu-buttons :menus="menus" @goAtencionMed="goAtencionMed" />
        </v-app-bar> -->
        <v-navigation-drawer v-model="drawer" absolute temporary>
            <v-list nav dense>
                <v-list-item-group v-model="group" active-class="obstetricia">
                    <v-list-item v-for="(menu, key) in menus" :key="key" :to="{ name: menu.path }" router exact>
                        <v-list-item-icon>
                            <v-icon>{{ menu.icon }}</v-icon>
                        </v-list-item-icon>
                        <v-list-item-title>{{ menu.text }}</v-list-item-title>
                    </v-list-item>
                </v-list-item-group>
            </v-list>
        </v-navigation-drawer>
        <v-card-text style="overflow-y: auto; height: calc(100% - 24px);">
            <router-view />
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState, mapGetters } from 'vuex'
import Historial from '../../js/components/Formatos/Consentimiento.vue'
// import Antecedentes from '../../js/components/Antecedentes/AntecedentesForm.vue'
// import DatosObstetricos from '../../js/components/DatosObstetricos/ObstetricoForm.vue'

export default {
    components: {
        Historial,
        // Antecedentes,
        // DatosObstetricos,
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
                <span class="font-weight-bold d-flex align-center">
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
    data: () => ({
        drawer: false,
        group: null,

        menus: [
            { text: 'SIGNOS VITALES', path: 'obstetricia.atencion.signos', icon: 'mdi-heart-pulse' },
            { text: 'NOTAS DE OBSTETRICIA', path: 'obstetricia.atencion.notas', icon: 'mdi-clipboard-edit-outline' },
            { text: 'BALANCE HÍDRICO', path: 'obstetricia.atencion.balance-hidrico', icon: 'mdi-scale-balance' },
        ],
    }),

    watch: {
        group() {
            this.drawer = false
        },
    },
    mounted() {
        //console.log('atenciones padre', this.atencion);
    },
    computed: {
        ...mapState({
            atencion: (state) => state.obstetricia.atencion.atencion,
            paciente: (state) => state.obstetricia.atencion.paciente,
        }),

        ...mapGetters({
            estancia: 'obstetricia/atencion/GET_ESTANCIA_ACTUAL',
        }),
        apellidosNombres() {
            let text = this.paciente.ApellidoPaterno
            if (this.paciente.ApellidoMaterno) {
                text += ` ${this.paciente.ApellidoMaterno}`
            }
            if (this.paciente.PrimerNombre) {
                text += ` ${this.paciente.PrimerNombre}`
            }
            if (this.paciente.SegundoNombre) {
                text += ` ${this.paciente.SegundoNombre}`
            }
            return text
        },

        // descripcionPaciente() {
        //     let descripcion = '';
        //     if (this.paciente.ApellidosNombres) descripcion += this.paciente.ApellidosNombres;
        //     if (this.paciente.FechaNacimiento) descripcion += ` - ${this.edadEnAnios(this.paciente.FechaNacimiento)}`;

        //     if (this.estancia.Secuencia >= 0) descripcion += ` (${this.estancia.Servicio})`

        //     return descripcion
        // },
        descripcionPaciente() {
            let descripcion = '';

            if (this.paciente.ApellidosNombres) {
                descripcion += this.paciente.ApellidosNombres;
            }
            if (this.paciente.FechaNacimiento) {
                descripcion += ` - ${this.edadEnAnios(this.paciente.FechaNacimiento)}`;
            }
            if (Array.isArray(this.atencion.Estancias)) {
                const estanciasOrdenadas = this.atencion.Estancias.slice().sort((a, b) => {
                    const fechaA = new Date(a.FechaHoraOcupacion);
                    const fechaB = new Date(b.FechaHoraOcupacion);
                    return fechaB - fechaA;
                });

                const estanciaValida = estanciasOrdenadas.find(e =>
                    e && (e.Recibido === true || e.Recibido === 1 || e.Recibido === "1" || e.Recibido === "true")
                );

                if (estanciaValida) {
                    descripcion += ` (${estanciaValida.Servicio})`;
                }
            }
            return descripcion;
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
        edadEnAnios(fecha) {
            let nacimiento = this.$moment(fecha);
            let hoy = this.$moment();
            let edad = hoy.diff(nacimiento, 'years');
            return edad + ' años';
        },

        goAtencionMed() {
            if (this.estancia?.Recibido) window.open(`/spa/emergencia/atencion/${this.atencion.IdAtencion}`, '_blank')
            else this.$toast('info', 'El Paciente todavía no ha sido recibido en el servicio')
        },
    },
}
</script>

<style></style>
