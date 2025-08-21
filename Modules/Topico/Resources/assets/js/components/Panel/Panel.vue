
<template>
    <v-card flat >
        <v-card-subtitle class="topico white--text" dark>
            <!-- Layout unificado -->
            <v-row no-gutters>
                <v-col cols="12">
            <v-btn icon small class="mr-1" dark title="Volver a ATENCIONES" @click="$router.push('/spa/topico/atenciones')">
                <v-icon>mdi-arrow-left-bold</v-icon>
            </v-btn>

            <!-- <v-toolbar-title>ENFERMERIA</v-toolbar-title> -->

            <!-- <v-chip small label color="#9c816d" class="font-weight-bold; mr-2" style="color: white; font-weight: bold;"><v-icon left>mdi-cash</v-icon>{{ atencion.IdCuenta }}</v-chip> -->
             <v-chip small label color="white" class="font-weight-bold; mr-2" style=" font-weight: bold;"><v-icon left>mdi-cash</v-icon>{{ atencion.IdCuenta }}</v-chip>
            <template v-if="$vuetify.breakpoint.smAndUp">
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
            <!-- <span class="ml-2 font-weight-bold">{{ apellidosNombres }} ({{ paciente.edadEscalaTexto }} - {{atencion.TipoFinanciamiento }}) ({{atencion.ServicioIngreso }}) </span> -->
            <span >{{ apellidosNombres }} ({{ paciente.edadEscalaTexto }} - {{atencion.TipoFinanciamiento }}) ({{atencion.ServicioIngreso }}) </span>
            
            <v-spacer></v-spacer>

            <!-- size tab app: {{  _heightCard  }} -->

            <!-- <v-btn icon title="Ir a la atención médica"  @click="goAtencionMed()">
                <v-avatar size="32">
                    <img src="/img/icon/doctor.png">
                </v-avatar>
            </v-btn> -->
            </template>
            
            </v-col>
            <v-col cols="12" v-if="$vuetify.breakpoint.xsOnly">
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
                    <span class="font-weight-bold">{{ apellidosNombres }} ({{ paciente.edadEscalaTexto }} - {{atencion.TipoFinanciamiento }}) ({{atencion.ServicioIngreso }}) </span>
            </v-col>
            </v-row>
        </v-card-subtitle>
        <v-bottom-navigation v-model="group" color="primary" dense>
            <template v-for="(menu, key) in menus">
                <v-btn v-if="!$vuetify.breakpoint.xsOnly" :key="`btn-${key}`"
                    @click="goTo(menu.path)" :disabled="canNavTopico==false">
                    <span>{{ menu.text }}</span>
                    <v-icon>{{ menu.icon }}</v-icon>
                </v-btn>

                <v-tooltip v-else :key="`tooltip-${key}`" bottom>
                    <template v-slot:activator="{ on, attrs }">
                        <v-btn style="min-width: 40px;"
                            v-bind="attrs"
                            v-on="on" :disabled="canNavTopico==false"
                            @click="goTo(menu.path)">
                            <v-icon>{{ menu.icon }}</v-icon>
                        </v-btn>
                    </template>
                    <span>{{ menu.text }}</span>
                </v-tooltip>
            </template>
        </v-bottom-navigation>
        <v-card-text style="overflow-y: auto; height: calc(100% - 24px);">
            <router-view />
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
            // { text: 'ECOCARDIOGRAMA', path: 'topico.atencion.ecocardiograma', icon: 'mdi-file-document-arrow-right' },
            { text: 'Filiación', path: 'topico.atencion.filiacion', icon: 'mdi-account-file-text' },
            { text: 'Consulta', path: 'topico.atencion.consulta', icon: 'mdi-file-sign' },
            { text: 'Diagnósticos', path: 'topico.atencion.diagnosticos', icon: 'mdi-loupe' },
            { text: 'Procedimientos', path: 'topico.atencion.procedimientos', icon: 'mdi-tools' },
            
            { text: 'Egreso', path: 'topico.atencion.egreso', icon: 'mdi-door-open' },
        ],
    }),

    computed: {
        ...mapState({
            canNavTopico: (state) => state.topico.atencion.canNavTopico,
            atencion: (state) => state.topico.atencion.atencion,
            paciente: (state) => state.topico.atencion.paciente,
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
        '$route'(to) {
            this.updateActiveTab();
        }
    },
    created() {
        this.updateActiveTab();
    },

    methods: {
        edadEnAnios(fecha) {
            let nacimiento = this.$moment(fecha);
            let hoy = this.$moment();
            let edad = hoy.diff(nacimiento, 'years');
            return edad + ' años';
        },
        goTo(pathName) {
            if (this.$route.name !== pathName) {
                this.$router.push({ name: pathName });
            }
        },
        updateActiveTab() {
            const currentRouteName = this.$route.name;
            const activeMenu = this.menus.find(menu => menu.path === currentRouteName);
            if (activeMenu) {
                this.group = this.menus.indexOf(activeMenu);
            }
        },
    },
}
</script>

<style>

</style>
