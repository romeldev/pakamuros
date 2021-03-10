<template>
    <v-app dark>
        <v-navigation-drawer
            v-model="drawer"
            :mini-variant="miniVariant"
            :clipped="clipped"
            fixed
            app
        >
            <v-list>
                <v-list-group
                    v-for="(grupo, i) in grupos"
                    :key="i"
                    :value="false"
                    :prepend-icon="grupo.icon"
                    :no-action="noAction"
                    v-if="barGroup(grupo.clave)"
                >
                    <template v-slot:activator>
                        <v-list-item-content>
                            <v-list-item-title>
                                <div class="text-wrap" style="width: 6rem">
                                    {{ grupo.title }}
                                </div>
                            </v-list-item-title>
                        </v-list-item-content>
                    </template>

                    <v-list-item
                        v-for="(item, j) in grupo.items"
                        :key="j"
                        :to="item.to"
                        router
                        exact
                        v-if="barItem(item.clave)"
                        class="ml-3"
                    >
                        <v-list-item-action>
                            <v-icon>{{ item.icon }}</v-icon>
                        </v-list-item-action>
                        <v-list-item-content>
                            <v-list-item-title>
                                <div class="text-wrap" style="width: 6rem">
                                    {{ item.title }}
                                </div>
                            </v-list-item-title>
                        </v-list-item-content>
                    </v-list-item>
                </v-list-group>
            </v-list>
        </v-navigation-drawer>
        <v-app-bar :clipped-left="clipped" fixed app>
            <v-app-bar-nav-icon @click.stop="drawer = !drawer"/>
            <!--<v-btn icon @click.stop="miniVariant = !miniVariant">
                            <v-icon>mdi-{{ `chevron-${miniVariant ? "right" : "left"}` }}</v-icon>
                        </v-btn>
                        <v-btn icon @click.stop="clipped = !clipped">
                            <v-icon>mdi-application</v-icon>
                        </v-btn>-->
            <v-btn icon @click.stop="fixed = !fixed">
                <v-icon>mdi-minus</v-icon>
            </v-btn>
            <v-toolbar-title v-text="title"/>
            <v-spacer/>
            <v-chip
                class="ma-2"
                color="green accent-4"
                outlined
                v-if="VueEnv === 'development' ? true : false"
            >
                <v-icon left> mdi-wrench</v-icon>
                Desarrollador VUE
            </v-chip>
            <v-chip
                class="ma-2"
                color="red darken-4"
                outlined
                v-if="LaravelEnv === 'local' ? true : false"
            >
                <v-icon left> mdi-wrench</v-icon>
                Desarrollador LARAVEL
            </v-chip>
            <notifications></notifications>
            <v-btn
                @click="update"
                fab
                dark
                outlined
                title="Actualizar"
                small
                color="primary"
            >
                <v-icon>mdi-refresh</v-icon>
            </v-btn>
            <v-btn icon @click.stop="rightDrawer = !rightDrawer">
                <v-icon>mdi-menu</v-icon>
            </v-btn>
        </v-app-bar>
        <v-main>
            <div class="mx-2">
                <transition mode="out-in">
                    <router-view/>
                </transition>
            </div>
        </v-main>
        <v-navigation-drawer v-model="rightDrawer" :right="right" temporary fixed>
            <v-list>
                <v-list-item-group>
                    <v-list-item @click.native="right = !right">
                        <v-list-item-action>
                            <v-icon light>mdi-repeat</v-icon>
                        </v-list-item-action>
                        <v-list-item-title>Switch drawer (click me)</v-list-item-title>
                    </v-list-item>
                    <v-list-item @click.native="displayPassForm">
                        <v-list-item-action>
                            <v-icon light>mdi-shield-lock-outline</v-icon>
                        </v-list-item-action>
                        <v-list-item-title>Cambiar contraseña</v-list-item-title>
                    </v-list-item>
                    <v-list-item @click.native="logout">
                        <v-list-item-action>
                            <v-icon light>mdi-power-standby</v-icon>
                        </v-list-item-action>
                        <v-list-item-title>Cerrar sesión</v-list-item-title>
                    </v-list-item>
                </v-list-item-group>
            </v-list>
        </v-navigation-drawer>
        <!-- <v-footer :absolute="!fixed" app>
                         <span>&copy; {{ new Date().getFullYear() }}</span>
                        </v-footer> -->
        <password-form
            :showDialog.sync="showPassForm"
            :return.sync="returnPassForm"
        ></password-form>
    </v-app>
</template>

<script>
import passwordForm from "../components/DialogPassChange";
import notifications from "./Notifications.vue";

export default {
    components: {passwordForm, notifications},
    props: ["user"],
    data() {
        return {
            clipped: false,
            showPassForm: false,
            returnPassForm: false,
            VueEnv: "development",
            LaravelEnv: "local",
            drawer: false,
            fixed: false,
            noAction: false,
            grupos: [
                {
                    icon: "mdi-flask",
                    clave: "LA",
                    title: "Laboratorio",
                    items: [
                        {
                            icon: "mdi-clipboard-edit-outline",
                            title: "Ordenes",
                            to: {name: "laboratorio.orden.index"},
                            clave: "specialItem",
                        },
                        /* {
                          icon: "mdi-clipboard-edit-outline",
                          title: "Reportes",
                          to: { name: "laboratorio.orden.reportes" },
                          clave: "specialItem",
                        },*/
                        {
                            icon: "mdi-account-outline",
                            title: "Personal",
                            to: {name: "personal-index"},
                            clave: "restringido",
                        },
                        {
                            icon: "mdi-notebook-outline",
                            title: "Plantillas",
                            to: {name: "examen-plantillas"},
                            clave: "specialItem",
                        },
                        {
                            icon: "mdi-test-tube",
                            title: "Items-plantilla",
                            to: {name: "items-plantilla"},
                            clave: "specialItem",
                        },
                    ],
                },
                {
                    icon: "mdi-cash-register",
                    clave: "CA",
                    title: "Caja",
                    items: [
                        {
                            icon: "mdi-cash",
                            title: "Nota de crédito",
                            to: {name: "caja-notacredito"},
                            clave: "NotaCredito",
                        },
                        {
                            icon: "mdi-file-pdf",
                            title: "Reporte caja diario",
                            to: {name: "caja-reporte"},
                            clave: "GestionCaja",
                        },
                    ],
                },
                {
                    icon: "mdi-shield-account-outline",
                    clave: "SI",
                    title: "Gestion de seguros SIS",
                    items: [
                        {
                            icon: "mdi-file-pdf",
                            title: "Mantenimiento asegurado",
                            to: {name: "mantenimiento-asegurado"},
                            clave: "Fua",
                        },
                    ],
                },
                {
                    icon: "mdi-charity",
                    clave: "CQ",
                    title: "Centro Quirurgico",
                    items: [
                        {
                            icon: "mdi-clipboard-edit-outline",
                            title: "Orden Pre-Operatoria",
                            to: {name: "CQ-solicitud-sala-operaciones"},
                            clave: "CQSalas",
                        },
                        {
                            icon: "mdi-clipboard-check-outline",
                            title: "Admision de Orden Operatoria",
                            to: "/spa/personal",
                            clave: "CPO",
                        },
                        {
                            icon: "mdi-hand-saw",
                            title: "Módulo Quirúrgico",
                            to: "/spa/examen-plantillas",
                            clave: "PO",
                        },
                        {
                            icon: "mdi-medical-bag",
                            title: "Dirección Medica",
                            to: "/spa/items-plantilla",
                            clave: "DireccionM",
                        },
                        {
                            icon: "mdi-clipboard-list-outline",
                            title: "Programación de Salas",
                            to: "/spa/items-plantilla",
                            clave: "PCM",
                        },
                        {
                            icon: "mdi-knife",
                            title: "Sala de Operaciones",
                            to: "/spa/items-plantilla",
                            clave: "SalaOp",
                        },
                        {
                            icon: "mdi-doctor",
                            title: "Asignación de Anestesiologos",
                            to: "/spa/items-plantilla",
                            clave: "SalaOp",
                        },
                    ],
                },
                {
                    icon: "mdi-hospital-box-outline",
                    clave: "OX",
                    title: "Oxígeno",
                    items: [
                        {
                            icon: "mdi-clipboard-edit-outline",
                            title: "Bienes contenedores",
                            to: {name: "gestion-contenedor"},
                            clave: "OXBC",
                        },
                        {
                            icon: "mdi-transfer",
                            title: "Trasiego",
                            to: {name: "trasiego"},
                            clave: "OXTR",
                        },
                        {
                            icon: "mdi-water-minus",
                            title: "Registro de consumo",
                            to: {name: "registro-consumo"},
                            clave: "OXCO",
                        },
                        {
                            icon: "mdi-water-plus",
                            title: "Registro de ingresos",
                            to: {name: "registro-ingreso"},
                            clave: "OXIN",
                        },
                        {
                            icon: "mdi-shape-circle-plus",
                            title: "Producción",
                            to: {name: "produccion"},
                            clave: "OXPR",
                        },
                        {
                            icon: "mdi-file-pdf",
                            title: "Reportes",
                            to: {name: "reportes"},
                            clave: "OXRE",
                        },
                    ],
                },

                {
                    icon: "mdi-progress-wrench",
                    clave: "SG",
                    title: "Mantenimiento",
                    items: [
                        {
                            icon: "mdi-account-settings",
                            title: "Usuarios y Roles",
                            to: {name: "mantenimiento-usuarios"},
                            clave: "Empleado",
                        },
                        {
                            icon: "mdi-file-table-outline",
                            title: "Catalogo Servicios",
                            to: {name: "mantenimiento-facturacion-catalogo-servicios"},
                            clave: "FacturacionCatalogoServicios",
                        },
                    ],
                },

                {
                    icon: "mdi-tools",
                    clave: "FC",
                    title: "Ajustes SGP",
                    items: [
                        {
                            icon: "mdi-database-import",
                            title: "Migración tarifario",
                            to: {name: "migracion-tarifario"},
                            clave: "FacturacionCatalogoServicios",
                        },
                    ],
                },
            ],
            miniVariant: false,
            right: true,
            rightDrawer: false,
            title: "JOEL TORRES FARRO",
        };
    },
    mounted() {
        /*this.$store.commit("SET_ADD_NOTIFICATION", {
          cant: 8,
          message: "Tienes ordenes pendientes",
        });*/
        const userEx = this.$store.getters.GET_USER;
        this.title = `${userEx.Nombres} ${userEx.ApellidoPaterno} ${userEx.ApellidoMaterno}`;
        this.title = this.title.toUpperCase();
        this.VueEnv = this.$store.getters.GET_ENV_VUE;
        this.LaravelEnv = this.$store.getters.GET_ENV_LARAVEL;
    },
    methods: {
        update() {
            axios
                .get("/cache/clear")
                .then((response) => {
                })
                .catch((error) => {
                    //console.log(error.config);
                })
                .finally(() => {
                    window.location.reload(true);
                });
        },
        logout() {
            const crsfToken = document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute("content");
            window.axios.defaults.headers.common["X-CSRF-TOKEN"] = crsfToken;
            axios
                .post("/logout")
                .then((response) => {
                    location.reload(true);
                })
                .catch((error) => {
                    console.log(error.config);
                });
        },
        displayPassForm() {
            this.rightDrawer = false;
            this.showPassForm = true;
        },
    },
};
</script>
<style scoped>
.v-enter-active,
.v-leave-active {
    transition: opacity 0.3s;
}

.v-enter, .v-leave-to /* .fade-leave-active below version 2.1.8 */
{
    opacity: 0;
}
</style>
