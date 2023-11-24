<template>
    <v-card flat tile>

        <!-- Paciente -->
        <v-card-subtitle class="purple lighten-2 white--text" dark>
            <v-row no-gutters>
                <v-col cols="12" class="d-flex">
                    <v-btn icon small class="mr-2" dark title="Volver" @click="$router.go(-1)">
                        <v-icon>mdi-arrow-left-bold</v-icon>
                    </v-btn>

                     <v-chip class="mr-3" small
                        color="white"
                        label
                        title="cuenta"
                    >
                        <v-icon left>
                            mdi-cash
                        </v-icon>
                        <b>{{atencion.IdCuenta}}</b>
                    </v-chip>

                    <v-icon dark>{{ paciente.IdTipoSexo==1? 'mdi-face-man': 'mdi-face-woman' }}</v-icon>

                    <span class="mr-3">{{ `${paciente.ApellidosNombres} - ${atencion.EdadText}` }}</span>

                    <span class="mr-3">({{atencion.TipoFinanciamiento }})</span>

                    <span>({{atencion.ServicioIngreso }})</span>

                    <v-spacer></v-spacer>

                    <!-- <Historial ref="Historial" />
                    <v-btn rounded small @click="$refs.Historial.open()" depressed>
                        <v-icon left>mdi-history</v-icon>
                        Historial
                    </v-btn> -->
                </v-col>
            </v-row>
        </v-card-subtitle>


        <TriajeViewer color="purple lighten-5" />

        <v-bottom-navigation dense
            v-model="btnNav"
            color="primary"
        >
            <template v-for="(menu, key ) in menus">
                <v-btn v-if="!$vuetify.breakpoint.smAndDown" :key="`btn-${key}`"
                    @click="navigateTo(menu.path)"
                    :disabled="canNavCe===false"
                >
                    <span v-if="!$vuetify.breakpoint.smAndDown">{{ menu.text }}</span>
                    <v-icon>{{ menu.icon }}</v-icon>
                </v-btn>

                <v-tooltip :key="`tooltop-${key}`" bottom v-else>
                    <template v-slot:activator="{ on, attrs }">
                        <v-btn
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

        <v-card-text class="pt-3 px-3">
            <router-view />
        </v-card-text>

    </v-card>
</template>

<script>
import { mapState } from 'vuex'
// import Historial from './../Consulta/Historial.vue'

export default {
    components: {
        // Historial,
    },
    data() {
        return {
            btnNav: null,
            drawer: false,
            group: null,

            menus: [
                { text: 'Filiacíon y Antecedentes', path: 'programas.gestante.atencion.filiacion', icon: 'mdi-card-account-details-outline' },
                { text: 'Datos Basales', path: 'programas.gestante.atencion.basales', icon: 'mdi-chart-bubble' },
                { text: 'Control', path: 'programas.gestante.atencion.control', icon: 'mdi-clipboard-edit-outline' },
                { text: 'Diagnosticos', path: 'programas.gestante.atencion.diagnosticos', icon: 'mdi-loupe' },
                { text: 'Ordenes/Solicitudes', path: 'programas.gestante.atencion.ordenes', icon: 'mdi-file-sign' },
                { text: 'Egreso', path: 'programas.gestante.atencion.egreso', icon: 'mdi-door-open' },
                { text: 'Impresión', path: 'programas.gestante.atencion.printer', icon: 'mdi-printer' },
            ],
        }
    },

    mounted() {
        const menuIndex = this.menus.findIndex(menu => menu.path === this.$router.currentRoute.name)
        this.btnNav = menuIndex || 0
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
            canNavCe: (state) => state.programas.atencion.canNavCe,
            atencion: (state) => state.programas.atencion.atencion,
            paciente: (state) => state.programas.atencion.paciente,
            servicios: (state) => state.repo.maestras.servicios,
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
