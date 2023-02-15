<template>
    <v-card outlined
        class="mx-auto overflow-hidden max-heigth"
    >
        <v-app-bar color="blue" dark class="elevation-1">
            <v-btn icon title="Informacion del Paciente">
                <v-icon>mdi-account-injury</v-icon>
            </v-btn>

            <v-toolbar-title>
                {{ menu.text }}
            </v-toolbar-title>

            <v-spacer></v-spacer>

            <v-app-bar-nav-icon @click.stop="drawer = !drawer">
                <v-icon>mdi-apps</v-icon>
            </v-app-bar-nav-icon>

            <!-- <v-btn icon>
                <v-icon>mdi-filter</v-icon>
            </v-btn> -->

            <!-- <v-btn icon>
                <v-icon>mdi-dots-vertical</v-icon>
            </v-btn> -->

            <template v-slot:extension>
                <InfoLine :atencion="atencion" :paciente="paciente" :estanciaActual="estanciaActual" />
            </template>
        </v-app-bar>

        <v-navigation-drawer
            v-model="drawer"
            absolute
            temporary
            right
        >
            <v-list nav dense>
                <v-list-item-group
                    v-model="group"
                    active-class="info--text text--accent-4"
                >
                    <v-list-item
                        v-for="(menu, key) in menus"
                        :key="key"
                        :to="{name: menu.path }"
                        router
                        exact
                    >
                        <v-list-item-icon>
                            <v-icon>{{ menu.icon }}</v-icon>
                        </v-list-item-icon>
                        <v-list-item-title>{{ menu.text }}</v-list-item-title>
                    </v-list-item>
                </v-list-item-group>
            </v-list>
        </v-navigation-drawer>

        <v-card-text class="max-heigth-scroll">
                <router-view />
                <!-- <v-row >
                    <v-col cols="12" v-for="i in 50" :key="i">
                        <v-card outlined>
                            Card {{i}}
                    </v-col>
                        </v-card>
                </v-row> -->
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState, mapGetters } from 'vuex'
import InfoLine from './InfoLine.vue'

export default {
    components: {
        InfoLine,
    },
    data() {
        return {
            drawer: false,
            group: null,

            menus: [
                { text: 'FILIACION', path: 'emer.atencion.filiacion', icon: 'mdi-information-outline' },
                // { text: 'ADMISION', path: 'emer.atencion.admision', icon: 'mdi-file' },
                { text: 'TRIAJE', path: 'emer.atencion.triaje', icon: 'mdi-stethoscope' },
                { text: 'CONSULTA RAPIDA', path: 'emer.atencion.consulta', icon: 'mdi-clipboard-text-outline' },
                // { text: 'DIAGNOSTICOS', path: 'emer.atencion.diagnosticos', icon: 'mdi-file' },
                // { text: 'MEDICAMENTOS', path: 'emer.atencion.receta-farms', icon: 'mdi-pill' },
                // { text: 'SOLICITUDES', path: 'emer.atencion.receta-servs', icon: 'mdi-file-move-outline' },
                { text: 'EVOLUCION', path: 'emer.atencion.evolucion', icon: 'mdi-chart-line-variant' },
                { text: 'DERIVACION', path: 'emer.atencion.derivacion', icon: 'mdi-swap-horizontal' },
                // { text: 'ENFERMERIA', path: 'emer.atencion.enfermeria', icon: 'mdi-bed' },
                // { text: 'INTERCONSULTAS', path: 'emer.atencion.interconsultas', icon: 'mdi-handshake' },
                { text: 'ALTA', path: 'emer.atencion.alta', icon: 'mdi-handshake' },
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
            estanciaActual: 'emergencia/atencion/GET_ESTANCIA_ACTUAL'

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
        height: calc(100vh - 80px - 64px - 42px);
        overflow-y: scroll;
    }
</style>
