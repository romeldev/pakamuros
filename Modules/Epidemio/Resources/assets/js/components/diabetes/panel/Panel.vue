<template>
    <v-card >
        <v-card-subtitle class="purple white--text" dark>

            <template v-if="$vuetify.breakpoint.xsOnly">
                <v-row no-gutters>
                <v-col cols="4">
                    <v-btn icon small dark title="Volver" @click="back()">
                        <v-icon>mdi-arrow-left-bold</v-icon>
                    </v-btn>

                    <v-chip class="mr-1" small color="white" label title="cuenta">

                        <b>{{ registro.Atencion.IdCuenta }}</b>
                    </v-chip>
                </v-col>
                <v-col cols="8">

                    <v-avatar color="white" size="28" title="Masculino" v-if="registro.Seguimiento.IdSexo == 1">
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

                    <span class="mr-1">{{ `${registro.Seguimiento.ApellidosNombres} - ${registro.Atencion.EdadText}`
                        }}</span>
                    </v-col>
                    <v-col cols="12">
                    <span class="mr-1">({{ registro.Atencion.TipoFinanciamiento }})</span>

                    <span>({{ registro.Atencion.ServicioIngreso }})</span>

                    <v-spacer></v-spacer>

                    <!-- <Historial ref="Historial" />
                    <v-btn rounded small @click="$refs.Historial.open()" depressed>
                        <v-icon left>mdi-history</v-icon>
                        Historial
                    </v-btn> -->
                </v-col>
            </v-row>
            </template>
            <template v-else>
                <v-row no-gutters>
                <v-col cols="12" class="d-flex">
                    <v-btn icon small class="mr-2" dark title="Volver" @click="back()">
                        <v-icon>mdi-arrow-left-bold</v-icon>
                    </v-btn>

                    <v-chip class="mr-2" small color="white" label title="cuenta">
                        <v-icon left>
                            mdi-cash
                        </v-icon>
                        <b>{{ registro.Atencion.IdCuenta }}</b>
                    </v-chip>

                    <v-icon dark>{{ registro.Seguimiento.IdSexo == 1 ? 'mdi-face-man' : 'mdi-face-woman' }}</v-icon>

                    <span class="mr-2">{{ `${registro.Seguimiento.ApellidosNombres} - ${registro.Atencion.EdadText}`
                        }}</span>

                    <span class="mr-2">({{ registro.Atencion.TipoFinanciamiento }})</span>

                    <span>({{ registro.Atencion.ServicioIngreso }})</span>

                    <v-spacer></v-spacer>

                    <!-- <Historial ref="Historial" />
                    <v-btn rounded small @click="$refs.Historial.open()" depressed>
                        <v-icon left>mdi-history</v-icon>
                        Historial
                    </v-btn> -->
                </v-col>
            </v-row>
            </template>
        </v-card-subtitle>
        <v-bottom-navigation dense v-model="btnNav" color="purple">
            <template v-for="(menu, key ) in menus">
                <v-btn v-if="!$vuetify.breakpoint.xsOnly" :key="`btn-${key}`" @click="navigateTo(menu.path)"
                    :disabled="altered">
                    <span v-if="!$vuetify.breakpoint.xsOnly">{{ menu.text }}</span>
                    <v-icon>{{ menu.icon }}</v-icon>
                </v-btn>

                <v-tooltip :key="`tooltop-${key}`" bottom v-else>
                    <template v-slot:activator="{ on, attrs }">
                        <v-btn style="min-width: 40px;" v-bind="attrs" v-on="on" @click="navigateTo(menu.path)">
                            <v-icon>{{ menu.icon }}</v-icon>
                        </v-btn>
                    </template>
                    <span>{{ menu.text }}</span>
                </v-tooltip>
            </template>
        </v-bottom-navigation>
        <v-card-text>
            <router-view />
        </v-card-text>
    </v-card>
</template>

<script>
import { mapActions, mapState, mapGetters } from "vuex";
export default {
    data: () => ({
        btnNav: null,
        canNavEpidemio: true,
        menusRaw: [
            { text: 'Resumen', path: 'epi.diabetes.resumen', icon: 'mdi-card-account-details-outline' },
            { text: 'Control', path: 'epi.diabetes.captacion', icon: 'mdi-clipboard-text-outline' },
            { text: 'Laboratorio', path: 'epi.diabetes.laboratorio', icon: 'mdi-flask-outline' },
            { text: 'Comorbilidades', path: 'epi.diabetes.comorbilidades', icon: 'mdi-loupe' },
            { text: 'Complicaciones', path: 'epi.diabetes.complicaciones', icon: 'mdi-alert-outline' },
            { text: 'Tratamiento', path: 'epi.diabetes.tratamiento', icon: 'mdi-pill' },
            { text: 'Aprobación', path: 'epi.diabetes.aprobacion', icon: 'mdi-check-circle-outline' },
        ],
    }),
    computed: {
        ...mapState({
            registro: state => state.epidemio.diabetes.form || [],
            prevRoute: state => state.epidemio.diabetes.prevRoute,
        }),
        ...mapGetters({
            altered: 'epidemio/diabetes/altered',
        }),
        menus() {
            let esControl = this.registro.Seguimiento.EsControl;
            if (esControl) return this.menusRaw;
            return this.menusRaw.map(menu => {
                if (menu.path === 'epi.diabetes.captacion') {
                    return { ...menu, text: 'Captación' }
                }
                return menu;
            });
        }
    },
    mounted() {
        this.getMaestras()
        const menuIndex = this.menus.findIndex((menu) => menu.path === this.$router.currentRoute.name)
        this.btnNav = menuIndex || 0
    },
    methods: {
        ...mapActions({
            getMaestras: "epidemio/diabetes/FETCH_MAESTRAS",
        }),
        back() {
            this.isNull(this.prevRoute?.name)
                ? this.$router.push({ name: "epi.diabetes" })
                : this.$router.push(this.prevRoute);
                // : this.$router.push({ name: "epi.diabetes", query: this.prevRoute.query});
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
