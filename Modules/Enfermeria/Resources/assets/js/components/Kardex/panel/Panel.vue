<template>
    <v-card flat>
        <v-card-subtitle class="enfermeria white--text" dark>
            <v-row no-gutters>
                <v-col cols="12" class="d-flex">
                    <v-tooltip bottom>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small class="mr-2" dark @click="back()" v-bind="attrs" v-on="on"
                                :loading="navLoading">
                                <v-icon>mdi-arrow-left-bold</v-icon>
                            </v-btn>
                        </template>
                        <span>Volver</span>
                    </v-tooltip>

                    <v-chip class="mr-3" small color="white" label title="cuenta">
                        <v-icon left>
                            mdi-cash
                        </v-icon>
                        <b>{{ registro.Atencion.IdCuenta }}</b>
                    </v-chip>
                    <v-spacer />

                    <!-- <Historial ref="Historial" />
                    <v-btn rounded small @click="$refs.Historial.open()" depressed>
                        <v-icon left>mdi-history</v-icon>
                        Historial
                    </v-btn> -->
                    <template v-for="(menu, key) in menus">
                        <v-tooltip :key="`tooltop-${key}`" bottom v-if="menu.path == 'enfermeria.kardex.seguimiento'">
                            <template v-slot:activator="{ on, attrs }">
                                <v-btn icon dark v-bind="attrs" v-on="on" :to="defaultRouteSeguimiento" router
                                    :loading="navLoading">
                                    <v-icon>{{ menu.icon }}</v-icon>
                                </v-btn>
                            </template>
                            <span>{{ menu.text }}</span>
                        </v-tooltip>

                        <v-tooltip v-else :key="`tooltop-${key}`" bottom>
                            <template v-slot:activator="{ on, attrs }">
                                <v-btn icon dark v-bind="attrs" v-on="on" :to="{ name: menu.path }" router>
                                    <v-icon>{{ menu.icon }}</v-icon>
                                </v-btn>
                            </template>
                            <span>{{ menu.text }}</span>
                        </v-tooltip>

                    </template>
                </v-col>
                <v-col cols="12" class="d-flex">
                    <v-icon dark>{{ registro.Paciente.IdSexo == 1 ? 'mdi-face-man' : 'mdi-face-woman' }}</v-icon>
                    <span class="mr-3">
                        {{ `${registro.Paciente.ApellidosNombres} - ${registro.Atencion.EdadText}` }}
                    </span>
                    <span class="mr-3">({{ registro.Atencion.TipoFinanciamiento }})</span>
                    <span>({{ registro.Atencion.ServicioIngreso }})</span>
                </v-col>
            </v-row>
        </v-card-subtitle>
        <!-- <v-bottom-navigation dense v-model="btnNav" color="enfermeria">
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
        </v-bottom-navigation> -->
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
        navLoading: false,
        prevRoute: null,
        menusRaw: [
            { text: 'Resumen', path: 'enfermeria.kardex.resumen', icon: 'mdi-card-account-details-outline' },
            { text: 'Control', path: 'enfermeria.kardex.control', icon: 'mdi-clipboard-text-outline' },
            { text: 'Seguimiento', path: 'enfermeria.kardex.seguimiento', icon: 'mdi-list-status' },
        ],
    }),
    computed: {
        ...mapState({
            registro: state => state.enfermeria.kardex.form || [],
            seguimientos: state => state.enfermeria.kardex.form.Seguimientos || [],
            seguimientoActual: state => state.enfermeria.kardex.SeguimientoActual
        }),
        ...mapGetters({
            altered: 'enfermeria/kardex/altered',
        }),
        menus() {
            return this.menusRaw
        },
        defaultRouteSeguimiento() {
            let IdSeguimiento = this.$route.params.IdSeguimiento ?? 0;
            return {
                name: `enfermeria.kardex.seguimiento.${IdSeguimiento ? 'soluciones' : 'blank'}`,
                params: {
                    IdSeguimiento: IdSeguimiento
                },
            }
        }
    },
    beforeRouteEnter(to, from, next) {
        next((vm) => {
            vm.prevRoute = from;
        });
    },
    mounted() {
        const menuIndex = this.menus.findIndex((menu) => menu.path === this.$router.currentRoute.name)
        this.btnNav = menuIndex || 0
    },
    methods: {
        ...mapActions({
            resetState: "enfermeria/kardex/resetState",
        }),
        back() {
            this.navLoading = true;
            this.isNull(this.prevRoute?.name)
            ? this.$router.push({ name: "enfermeria.atencion.kardex", params: { id: this.registro.IdAtencion } })
            : this.$router.back();
            this.resetState();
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
