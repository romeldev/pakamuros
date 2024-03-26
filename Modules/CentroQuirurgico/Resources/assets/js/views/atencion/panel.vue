<template>
    <v-card flat>
        <v-card-subtitle class="cqx white--text" dark>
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

                    <span class="mr-3">{{ paciente.ApellidosNombres }}</span>

                    <span class="mr-3">({{ atencion.FuenteFinanciamiento }})</span>

                    <span>({{atencion.ServicioIngreso }})</span>

                    <v-spacer></v-spacer>
                </v-col>
            </v-row>
        </v-card-subtitle>

        <v-bottom-navigation dense
            v-model="btnNav"
            color="cqx"
        >
            <template v-for="(menu, key ) in menus">
                <v-btn v-if="!$vuetify.breakpoint.smAndDown" :key="`btn-${key}`"
                    @click="navigateTo(menu.path)"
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
export default {
    data() {
        return {
            btnNav: null,
            drawer: false,
            group: null,

            menus: [
                { text: 'Filiación', path: 'cqx.atencion.filiacion', icon: 'mdi-card-account-details-outline' },
                { text: 'Anestesiologo', path: 'cqx.atencion.anestesiologo', icon: 'mdi-clipboard-edit-outline' },
                { text: 'Cirujano', path: 'cqx.atencion.cirujano', icon: 'mdi-clipboard-edit-outline' },
                // { text: 'Enfermeria', path: 'cqx.atencion.enfermeria', icon: 'mdi-clipboard-edit-outline' },
                // { text: 'URPA', path: 'cqx.atencion.urpa', icon: 'mdi-bed-clock' },
            ],
        }
    },

    mounted() {
        const menuIndex = this.menus.findIndex((menu) => menu.path === this.$router.currentRoute.name)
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
            atencion: (state) => state.cqx.atencion.data,
            paciente: (state) => state.cqx.atencion.data.Paciente || {},
        }),

        tieneAlta() {
            return false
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
