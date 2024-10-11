<template>
    <v-card flat>
        <v-card-subtitle class="enfermeria white--text" dark>
            <v-row no-gutters>
                <v-col cols="12" class="d-flex">
                    <v-btn icon small class="mr-2" dark title="Volver" @click="back()">
                        <v-icon>mdi-arrow-left-bold</v-icon>
                    </v-btn>

                    <v-chip class="mr-3" small color="white" label title="cuenta">
                        <v-icon left>
                            mdi-cash
                        </v-icon>
                        <b>{{ registro.Atencion.IdCuenta }}</b>
                    </v-chip>

                    <v-icon dark>{{ registro.Paciente.IdSexo == 1 ? 'mdi-face-man' : 'mdi-face-woman' }}</v-icon>

                    <span class="mr-3">{{ `${registro.Paciente.ApellidosNombres} - ${registro.Atencion.EdadText}`
                        }}</span>

                    <span class="mr-3">({{ registro.Atencion.TipoFinanciamiento }})</span>

                    <span>({{ registro.Atencion.ServicioIngreso }})</span>

                    <v-spacer></v-spacer>

                    <!-- <Historial ref="Historial" />
                    <v-btn rounded small @click="$refs.Historial.open()" depressed>
                        <v-icon left>mdi-history</v-icon>
                        Historial
                    </v-btn> -->
                </v-col>
            </v-row>
        </v-card-subtitle>
        <v-bottom-navigation dense v-model="btnNav" color="enfermeria">
            <template v-for="(menu, key ) in menus">
                <v-btn v-if="!$vuetify.breakpoint.smAndDown" :key="`btn-${key}`" @click="navigateTo(menu.path)"
                    :disabled="altered">
                    <span v-if="!$vuetify.breakpoint.smAndDown">{{ menu.text }}</span>
                    <v-icon>{{ menu.icon }}</v-icon>
                </v-btn>

                <v-tooltip :key="`tooltop-${key}`" bottom v-else>
                    <template v-slot:activator="{ on, attrs }">
                        <v-btn v-bind="attrs" v-on="on" @click="navigateTo(menu.path)">
                            <v-icon>{{ menu.icon }}</v-icon>
                        </v-btn>
                    </template>
                    <span>{{ menu.text }}</span>
                </v-tooltip>
            </template>
        </v-bottom-navigation>
        <v-card-text class="pt-3 px-3">
            <router-view />
        </v-card-text>
    </v-card>
</template>

<script>
import { mapActions, mapState, mapGetters } from "vuex";
export default {
    data: () => ({
        btnNav: null,
        prevRoute: null,
        menusRaw: [
            { text: 'Resumen', path: 'enfermeria.kardex.resumen', icon: 'mdi-card-account-details-outline' },
            { text: 'Control', path: 'enfermeria.kardex.control', icon: 'mdi-clipboard-text-outline' },
            { text: 'Laboratorio', path: 'enfermeria.kardex.laboratorio', icon: 'mdi-flask-outline' },
            { text: 'Comorbilidades', path: 'enfermeria.kardex.comorbilidades', icon: 'mdi-loupe' },
            { text: 'Complicaciones', path: 'enfermeria.kardex.complicaciones', icon: 'mdi-alert-outline' },
            { text: 'Tratamiento', path: 'enfermeria.kardex.tratamiento', icon: 'mdi-pill' },
            { text: 'Aprobación', path: 'enfermeria.kardex.aprobacion', icon: 'mdi-check-circle-outline' },
        ],
    }),
    computed: {
        ...mapState({
            registro: state => state.enfermeria.kardex.form || [],
        }),
        ...mapGetters({
            altered: 'enfermeria/kardex/altered',
        }),
        menus() {
            return this.menusRaw
        }
    },
    beforeRouteEnter(to, from, next) {
        next((vm) => {
            vm.prevRoute = from;
        });
    },
    mounted() {
        // this.getMaestras()
        const menuIndex = this.menus.findIndex((menu) => menu.path === this.$router.currentRoute.name)
        this.btnNav = menuIndex || 0
    },
    methods: {
        ...mapActions({
            // getMaestras: "epidemio/diabetes/FETCH_MAESTRAS",
        }),
        back() {
            this.isNull(this.prevRoute?.name)
                ? this.$router.push({ name: "enfermeria.atencion.kardex", params: { id: this.registro.IdAtencion } })
                : this.$router.back();
        },
        navigateTo(path) {
            const currentRoute = this.$router.currentRoute
            if (currentRoute.name !== path) {
                this.$router.replace({ name: path })
            }
        },
    }
}
</script>

<style></style>
