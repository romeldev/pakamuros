<template>
    <v-app dark>

        <navegation-drawer-left :drawer.sync="drawer" :clipped.sync="clipped" :miniVariant.sync="miniVariant"
            :noAction.sync="noAction" ></navegation-drawer-left>

        <v-app-bar :clipped-left="clipped" fixed app :style="{ backgroundImage: 'url(' + logos.Cabecera + ')' }" :class="{'drawer-open': drawer, 'drawer-closed': !drawer}" class="custom-app-bar" >
            <v-app-bar-nav-icon @click.stop="drawer = !drawer" :style="logos.Cabecera ?
                'color: white; height: 35px;' : ''"/>
            <!-- :style="logos.Cabecera ? 'color: white; height: 35px;' : ''" -->
            <div v-if="isDateExceeded">
                <Tema :snowflakeSpeed="0.2" :snowflakeCount="40" />
            </div>
                <!-- En caso de que la fecha haya pasado, no se renderiza nada o se muestra algo alternativo -->
            <div v-else>
                <!-- Podrías dejarlo vacío o mostrar un mensaje -->
                <!-- <Tema :snowflakeSpeed="0.2" :snowflakeCount="40" :disabled="true" /> -->
            </div>
            <!-- <v-btn icon @click="$router.push({ name: 'home.logs' })" fab :style="logos.Cabecera ? 'background-color: white; height: 35px; width: 35px;' : ''">
                <v-icon>mdi-home</v-icon>
            </v-btn> -->
            <v-btn v-if="$vuetify.breakpoint.smAndDown" @click="$router.push({ name: 'home.logs' })" fab icon small class="ml-n1 ma-0 mr-n2"
                    :style="logos.Cabecera ? 'background-color: white; height: 30px; width: 30px;' : ''">
                <v-icon>mdi-home</v-icon>
            </v-btn>
            <v-btn v-else icon @click="$router.push({ name: 'home.logs' })" :style="logos.Cabecera ? 'background-color: white; height: 35px; width: 35px;' : ''">
                <v-icon>mdi-home</v-icon>
            </v-btn>
            <v-toolbar-title>
                <v-menu bottom offset-y>
                    <template v-slot:activator="{ on, attrs }">
                        <!-- Botón para pantallas pequeñas (smAndDown) -->
                        <v-btn v-if="$vuetify.breakpoint.smAndDown" v-bind="attrs" v-on="on" fab icon small  :title="title"
                                :style="logos.Cabecera ? 'background-color: white; margin-left: 16px; width: 28px; height: 28px;' : ''">
                            <v-icon dark>mdi-account-circle-outline</v-icon>
                        </v-btn>
                        <!-- Botón para pantallas grandes (md y superiores) -->
                        <v-btn v-else v-bind="attrs" v-on="on" text :style="logos.Cabecera ? 'background-color: white; margin-left: 6px; height: 28px;' : ''">
                            <v-icon left dark>mdi-account-circle-outline</v-icon>
                            {{ title }}
                            <v-icon right dark>mdi-arrow-down-drop-circle-outline</v-icon>
                        </v-btn>
                    </template>
                    <v-list>
                        <v-list-item v-if="$vuetify.breakpoint.smAndDown">
                            <v-list-item-action>
                                <v-icon light class="success--text">mdi-account-circle</v-icon>
                            </v-list-item-action>
                            <v-list-item-title class="success--text">{{ title }}</v-list-item-title>
                        </v-list-item>
                        <v-list-item @click="showPassForm = true">
                            <v-list-item-action>
                                <v-icon light>mdi-shield-lock-outline</v-icon>
                            </v-list-item-action>
                            <v-list-item-title>Cambiar clave web</v-list-item-title>
                        </v-list-item>
                        <v-list-item @click="$router.push({ name: 'home.logs' })">
                            <v-list-item-action>
                                <v-icon light>mdi-fingerprint</v-icon>
                            </v-list-item-action>
                            <v-list-item-title>Registro de actividades</v-list-item-title>
                        </v-list-item>
                        <v-list-item @click="logout">
                            <v-list-item-action>
                                <v-icon light class="error--text">mdi-power-standby</v-icon>
                            </v-list-item-action>
                            <v-list-item-title class="error--text">Cerrar sesión</v-list-item-title>
                        </v-list-item>
                    </v-list>
                </v-menu>
                <v-menu bottom offset-y :value="showReports">
                    <template v-slot:activator="{ on, attrs }">
                        <!-- Botón para pantallas extra pequeñas (xsOnly) -->
                        <v-btn v-if="$vuetify.breakpoint.xsOnly" v-bind="attrs" v-on="on" @click="showReports = true" fab icon small class="ma-0 mr-2"
                                title="REPORTES" :style="logos.Cabecera ? 'background-color: white; width: 28px; height: 28px;' : ''">
                            <v-icon dark>mdi-file-document</v-icon>
                        </v-btn>
                        <!-- Botón para pantallas más grandes (sm y superiores) -->
                        <v-btn v-else v-bind="attrs" v-on="on" @click="showReports = true" text :style="logos.Cabecera ? 'background-color: white; margin-left: 6px; height: 28px;' : ''">
                            <v-icon left dark>mdi-file-document</v-icon>
                            REPORTES
                            <v-icon right dark>mdi-arrow-down-drop-circle-outline</v-icon>
                        </v-btn>
                    </template>
                    <v-list class="py-0" style="max-height: 80vh; overflow-y: auto;">
                        <v-menu top offset-x v-for="(grupo, i) in ReportGroups" :key="i"
                            v-if="$canReportGroup(grupo.clave)" open-on-hover>
                            <template v-slot:activator="{ on, attrs }">
                                <v-list-item v-bind="attrs" v-on="on" link>
                                    <v-list-item-title>
                                        <VueIcon light :color="grupo.color" :icon="grupo.icon" style="font-size: 20px;"/>
                                        {{ grupo.title }}
                                    </v-list-item-title>
                                </v-list-item>
                            </template>
                            <v-list dense class="py-0" style="max-height: 70vh; overflow-y: auto;">
                                <v-list-item v-for="(item, j) in grupo.items" :key="j" :to="item.to" link
                                    @click="showReports = false" router exact v-if="canReportItem(item.clave)">
                                    <v-list-item-action>
                                        <VueIcon light :icon="item.icon" style="font-size: 20px;"/>
                                    </v-list-item-action>
                                    <v-list-item-content style="margin-left: -20px;">
                                        <v-list-item-title>
                                            <div class="text-wrap" style="width: 6rem">
                                                {{ item.title }}
                                            </div>
                                        </v-list-item-title>
                                    </v-list-item-content>
                                </v-list-item>
                            </v-list>
                        </v-menu>
                    </v-list>
                </v-menu>
            </v-toolbar-title>
            <v-spacer />


            <!-- <div class="align-center justify-center"> pt-2
                <v-icon size="40" color="primary">mdi-av-timer</v-icon>
                <i class="fas fa-clock text-primary fa-2x"></i>
            </div>
            <div class="mr-2">
                <Clock />
            </div> -->

            <template v-if="$vuetify.breakpoint.mdAndUp">
                <v-chip class="ma-2" color="#3FB27F" outlined v-if="VueEnv === 'development' ? true : false">
                    <v-icon> mdi-vuejs</v-icon>

                </v-chip>
                <v-chip class="ma-2" color="#FF2D20" outlined v-if="LaravelEnv === 'local' ? true : false">
                    <v-icon> mdi-laravel</v-icon>

                </v-chip>
            </template>

            

            <GestionCama ref="GestionCama"/>
            <!-- Botón para pantallas extra pequeñas (xsOnly) -->
            <v-btn v-if="$vuetify.breakpoint.xsOnly && $canItem('GestionCama', 'Consultar')" class="mr-1"
                fab dark style="width: 28px; height: 28px" color="orange" @click="$refs.GestionCama.open()" title="Gestión de camas" >
                    <v-icon size="16">mdi-bed</v-icon> <!-- Tamaño de icono más pequeño -->
            </v-btn>

            

            <!-- Botón para pantallas más grandes (sm y superiores) -->
            <v-btn v-else-if="$canItem('GestionCama', 'Consultar')" icon @click="$refs.GestionCama.open()" title="Gestión de camas">
                <v-avatar class="orange" size="38">
                    <v-icon color="white">mdi-bed</v-icon> <!-- Tamaño de icono estándar -->
                </v-avatar>
            </v-btn>

            <ConsultaAsegurado ref="ConsultaAsegurado" />
            <btn-tool
                class="mr-1"
                label="SU"
                title="Consulta SUSALUD"
                color="susalud"
                @click="$refs.ConsultaAsegurado.open()"
                v-if="$canItem('SuAcreditacion', 'Consultar')"
            ></btn-tool>

            <MedicamentosStocks ref="MedicamentosStocks" />
            <ConsultaReniec ref="ConsultaReniec" :show-open-btn="false" hide-button-accept />
            <!-- Botón para pantallas extra pequeñas (xsOnly) -->
            <v-btn v-if="$vuetify.breakpoint.xsOnly" fab dark style="width: 28px; height: 28px" color="#7e0047" class="mr-1"
                @click="$refs.ConsultaReniec.open()" title="Buscar Reniec" >
                    <span class="white--text" style="font-size: 12px;"> <b>RE</b></span> <!-- Tamaño de texto más pequeño -->
            </v-btn>

            <!-- Botón para pantallas más grandes (sm y superiores) -->
            <v-btn v-else icon @click="$refs.ConsultaReniec.open()" title="Buscar Reniec" >
                <v-avatar color="#7e0047" size="38">
                    <span class="white--text" style="font-size: 16px;"> <b>RE</b></span> <!-- Tamaño de texto estándar -->
                </v-avatar>
            </v-btn>

            <ConsultaFiliacionSis ref="ConsultaFiliacion" :show-open-btn="false" hide-button-accept />
            <!-- Botón para pantallas extra pequeñas (xsOnly) -->
            <v-btn v-if="$vuetify.breakpoint.xsOnly" fab dark style="width: 28px; height: 28px" color="#00609A" class="mr-1"
                @click="$refs.ConsultaFiliacion.open()" title="Buscar Filiación" >
                    <span class="white--text" style="font-size: 12px;"> <b>SIS</b></span> <!-- Tamaño de texto más pequeño -->
            </v-btn>

            <!-- Botón para pantallas más grandes (sm y superiores) -->
            <v-btn v-else icon @click="$refs.ConsultaFiliacion.open()" title="Buscar Filiación" >
                <v-avatar color="#00609A" size="38">
                    <span class="white--text" style="font-size: 16px;"> <b>SIS</b></span> <!-- Tamaño de texto estándar -->
                </v-avatar>
            </v-btn>

            <ConsultaReferencia ref="ConsultaReferencia" />
            <!-- Botón para pantallas extra pequeñas (xsOnly) -->
            <v-btn v-if="$vuetify.breakpoint.xsOnly" fab dark style="width: 28px; height: 28px" color="#339DBF" class="mr-1"
                @click="$refs.ConsultaReferencia.open()" title="Buscar Referencia" >
                    <span class="white--text" style="font-size: 12px;"> <b>RC</b></span> <!-- Tamaño de texto más pequeño -->
            </v-btn>

            <!-- Botón para pantallas más grandes (sm y superiores) -->
            <v-btn v-else icon @click="$refs.ConsultaReferencia.open()" title="Buscar Referencia" >
                <v-avatar color="#339DBF" size="38">
                    <span class="white--text" style="font-size: 16px;"> <b>RC</b></span> <!-- Tamaño de texto estándar -->
                </v-avatar>
            </v-btn>

            <!-- Botón para pantallas extra pequeñas (xsOnly) -->
            <v-btn v-if="$vuetify.breakpoint.xsOnly" @click="onClear" fab dark title="Limpiar caché" style="width: 28px; height: 28px" color="primary" >
                <v-icon size="16">mdi-broom</v-icon> <!-- Tamaño de icono más pequeño -->
            </v-btn>

            <!-- Botón para pantallas más grandes (sm y superiores) -->
            <v-btn v-else @click="onClear" fab dark title="Limpiar caché" small color="primary" >
                <v-icon>mdi-broom</v-icon> <!-- Tamaño de icono estándar -->
            </v-btn>

            <!-- <notifications></notifications> -->
            <!--v-btn @click="update" fab dark outlined title="Actualizar" small color="primary">
                <v-icon>mdi-refresh</v-icon>
            </v-btn-->
            <v-btn v-if="$vuetify.breakpoint.xsOnly" fab icon x-small @click.stop="rightDrawer = !rightDrawer"
                    :style="logos.Cabecera ? 'background-color: white; width: 28px; margin-left: 4px; height: 28px; ' : ''">
                <v-icon size="20">mdi-cog</v-icon>
            </v-btn>
            <v-btn v-else icon @click.stop="rightDrawer = !rightDrawer"
                    :style="logos.Cabecera ? 'background-color: white; width: 35px; height: 35px; margin-left: 4px; ' : ''">
                <v-icon>mdi-cog</v-icon>
            </v-btn>
        </v-app-bar>

        <v-main :class="{'drawer-open': drawer, 'drawer-closed': !drawer}" style="display: flex;">
            <div>
                <transition mode="out-in">
                    <router-view />
                </transition>
            </div>
        </v-main>

        <navegation-drawer-right id="custom-nav-right" :right.sync="right"
            :rightDrawer.sync="rightDrawer"></navegation-drawer-right>

        <password-form :showDialog.sync="showPassForm" :return.sync="returnPassForm"></password-form>
        <!-- <v-footer fixed app inset id="footer-wrapper">
            <strong>{{ new Date().getFullYear() }} - Pakamuros Soft</strong>
            <v-spacer></v-spacer>
            <v-img src="/img/BuenasPracticasServir.png" max-width="11rem" max-height="2rem"></v-img>
            <v-img src="/img/PcmLogo.png" max-width="11rem" max-height="2rem"></v-img>
        </v-footer> -->
        <!-- {{ new Date().getFullYear() }} — <strong>Pakamuros Soft</strong>
            <v-spacer></v-spacer>
            <v-img src="/img/BuenasPracticasServir.png" max-width="11rem" max-height="2rem"></v-img>
            <v-img src="/img/PcmLogo.png" max-width="11rem" max-height="2rem"></v-img> -->

            <!-- <v-footer fixed app class="footer"> -->

                <!-- <v-container> -->
                  <!-- <v-row align="center" justify="space-between"> -->
                    <!-- <v-row align="center" justify="center">
                        <v-col class="d-flex justify-center" cols="auto"> -->
                    <!-- <v-col class="d-flex align-center" cols="auto"> -->
                      <!-- <strong>{{ new Date().getFullYear() }} - Pakamuros Soft</strong>
                    </v-col> -->
                    <!-- <v-col class="d-flex justify-end" cols="auto">
                      <v-img class="footer-image" src="/img/BuenasPracticasServir.png" max-width="9rem" max-height="2em"></v-img>
                      <v-img class="footer-image" src="/img/PcmLogo.png" max-width="9rem" max-height="2rem"></v-img>
                    </v-col> -->
                    <!-- <v-col class="d-flex justify-end" cols="auto"> -->
                        <!-- <v-img class="footer-image" src="/img/BuenasPracticasServir.png"
                               style="width: 9rem; height: auto; object-fit: contain;"></v-img>
                        <v-img class="footer-image" src="/img/PcmLogo.png"
                               style="width: 9rem; height: auto; object-fit: contain;"></v-img> -->
                      <!-- </v-col> -->
                  <!-- </v-row> -->
                <!-- </v-container> -->
              <!-- </v-footer> -->


    </v-app>
</template>

<script>
import passwordForm from "../components/DialogPassChange";
import navegationDrawerLeft from "./NavegationDraweLeft.vue";
import NavegationDrawerRight from "./NavegationDrawerRight.vue";
import notifications from "./Notifications.vue";
import { reportOptions } from '../config/reports';

import { mapState } from 'vuex';

import GestionCama from '@moduleCommon/components/GestionCama/GestionCama.vue';
import ConsultaAsegurado from '@moduleSusalud/components/Acreditacion/ConsultaAsegurado.vue';

import Tema from "./Tema.vue";
import Clock from "./Clock.vue";
import BtnTool from "./BtnTool.vue";

export default {
    components: {
        passwordForm,
        navegationDrawerLeft,
        notifications,
        NavegationDrawerRight,
        GestionCama,
        ConsultaAsegurado,
        Clock,
        Tema,
        BtnTool,
    },
    props: ["user"],
    data() {
        return {
            logos: {
                Cabecera: '' // Aquí se cargará la imagen de fondo
            },
            targetStartDate: new Date(new Date().getFullYear(), 11, 1, 0, 0), // 1 de diciembre a las 00:00 (mes = 11 porque enero es 0)
            targetEndDate: new Date(new Date().getFullYear() + 1, 0, 1, 0, 0), // 1 de enero a las 00:00
            darkTheme: false,
            clipped: false,
            returnPassForm: false,
            showReports: false,
            showPassForm: false,
            VueEnv: "development",
            LaravelEnv: "local",
            drawer: !this.$vuetify.breakpoint.smAndDown, // `false` si es una pantalla pequeña, `true` si no
            fixed: false,
            noAction: false,
            miniVariant: false,
            right: true,
            rightDrawer: false,
            title: "PAKAMUROS SOFT",
            idUser: null,
            ReportGroups: [],
        };
    },
    watch: {
        // Cuando se cambia el tamaño de la pantalla, ajustamos el valor del drawer
        '$vuetify.breakpoint.smAndDown': function(val) {
        if (val) {
            this.drawer = false; // Para pantallas pequeñas, el drawer estará cerrado por defecto
        }
        },
    },
    mounted() {
        const userEx = this.$store.getters.GET_USER;
        this.title = `${userEx.Nombres} ${userEx.ApellidoPaterno} ${userEx.ApellidoMaterno}`;
        //SET USER AGENT
        let userAgent = this.$store.getters.GET_USER_ID + '|' + this.$store.getters.GET_USER_FULLNAME;
        window.axios.defaults.headers.common['X-User-Agent'] = userAgent;
        //SET USER AGENT
        this.idUser = userEx.IdEmpleado;
        this.title = this.title.toUpperCase();
        this.VueEnv = this.$store.getters.GET_ENV_VUE;
        this.LaravelEnv = this.$store.getters.GET_ENV_LARAVEL;
        this.ReportGroups = reportOptions;

        this.$store.commit('SET_ZOOM', this.zoom);
        this.fetchLogos();
        this.startSocket()

        // let pulling = this.$store.state.system?.config?.PrinterPulling || 600000
        // this.$store.dispatch('printer/fetchConnections')
        // setInterval(() => {
        //     this.$store.dispatch('printer/fetchConnections')
        // }, pulling)
        this.$nextTick(() => {
            const channel = window.Echo.private('derivacion');
            
            // Verificar suscripción
            channel.subscription.bind('subscribed', () => {
                console.log("¡Suscripción exitosa!");
            });
            
            // Escuchar eventos
            channel.listen('.estanciaEvents', (data) => {
                console.log("¡Suscripción exitosa!");
                // this.$toast('success', `Solicitud de cama: ${data.message}`, { timeout: 40000});
            });
        });
    },

    computed: {
        themeMessage() {
            return this.darkTheme === true ? "MODO DIA" : "MODO NOCHE";
        },

        ...mapState({
            zoom: state => state.config.zoom,
        }),
        isDateExceeded() {
            const currentDate = new Date();

            // Establece las fechas sin el año, solo mes y día, por lo que se compara siempre para todos los años.
            const startDate = new Date(currentDate.getFullYear(), 11, 1, 0, 0); // 1 de diciembre a las 00:00
            const endDate = new Date(currentDate.getFullYear() + 1, 0, 1, 0, 0); // 1 de enero a las 00:00

            // Compara si la fecha actual está dentro del rango de 1 diciembre a 1 enero
            return currentDate >= startDate && currentDate <= endDate;
        }

    },

    created() {
        window.addEventListener('keydown', this.handleKeyDown);
        this.connectSocket();
    },
    beforeDestroy() {
        this.finishSocket()
        window.removeEventListener('keydown', this.handleKeyDown);
        Echo.leave('derivacion');
    },

    methods: {
        startSocket() {
            Echo.private('auth').listen('.watch-printers', (e) => {
                const data = e.payload
                this.$store.commit('printer/SET_CONNECTIONS', data)
            })
        },
        connectSocket() {
            Echo.private('derivacion')
                .listen('.estanciaEvents', (e) => {
                    const opcionesToastr = {
                        closeButton: true,
                        timeOut: 30000,
                        preventDuplicates: true,
                        positionClass: 'toast-top-right',
                    };

                    let tipo = 'Advertencia';
                    let metodo = Toastr.warning;

                    switch (e.action) {
                        case 'success':
                            tipo = 'Éxito';
                            metodo = Toastr.success;
                            break;
                        case 'error':
                            tipo = 'Error';
                            metodo = Toastr.error;
                            break;
                        case 'create':
                        default:
                            tipo = 'Advertencia';
                            metodo = Toastr.warning;
                            break;
                    }

                    metodo.call(Toastr, e.message || 'Mensaje no definido', tipo, opcionesToastr);
                });
        },
        async fetchLogos() {
            try {
                const response = await axios.get('/common/sistema/logos');
                this.logos = response.data.data; // Asume que el backend retorna un objeto con las imágenes
            } catch (error) {
                console.error('Error al cargar las imágenes:', error);
            }
        },
        handleKeyDown(event) {
            //press F3
            let can = this.$canPermissions('Farmacia - Puede ver stock de medicamentos');
            if (event.keyCode === 114 && can) {
                this.$refs.MedicamentosStocks.open();
                event.preventDefault()
            }
        },

        finishSocket() {
            Echo.leave("auth");
        },

        changeTheme() {
            this.$vuetify.theme.dark = !this.darkTheme;
            this.darkTheme = !this.darkTheme;
        },

        update() {
            axios.get("/cache/clear")
                .then((response) => { })
                .finally(() => {
                    this.$router.replace({ query: null });
                    window.location.reload(true);
                    // window.location.href = window.location.href;
                });
        },

        logout() {
            const crsfToken = document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute("content");
            window.axios.defaults.headers.common["X-CSRF-TOKEN"] = crsfToken;

            axios.post("/logout")
                .then((response) => {
                    this.$store.commit("farmacia/maestras/SET_SHOW_PRODUCTO_VENCIDO", true);
                    window.location.reload(true);
                })
                .catch((error) => {
                    console.log(error.config);
                });
        },

        async onClear() {
            try {
                this.saving = true
                const data = await axios.get("/cache/clear")
                this.$toast('info', 'Cache limpiado!')
            } catch (error) {
                console.error(error.message);
                this.$toast('error', 'Error al limpiar cache')
            } finally {
                this.saving = false
                this.$router.replace({ query: null });
                window.location.href = window.location.href;
            }
        },
    },
};
</script>
<style scoped>
/* .drawer-open {
    margin-left: 9px; /* Margen cuando la barra lateral está abierta 
} */

.drawer-closed {
    margin-left: 0; /* Sin margen cuando la barra lateral está cerrada */
}
.custom-app-bar {
  position: absolute;
  background-size: cover;
  background-position: top;
}

.custom-app-bar::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  /* background-image: url('/img/navidad.webp'); */
  background-size: cover;
  background-position: top;
  opacity: 0.8; /* Opacidad de la imagen (0 es completamente transparente, 1 es completamente opaco) */
  z-index: -1; /* Asegura que la imagen esté detrás del contenido */
}
.v-enter-active,
.v-leave-active {
    transition: opacity 0.3s;
}

.v-enter,
.v-leave-to

/* .fade-leave-active below version 2.1.8 */
    {
    opacity: 0;
}

#footer-wrapper * {
    display: none;
}

#footer-wrapper:hover * {
    display: block;
}
.footer {
    position: fixed; /* Mantiene el footer fijo en la parte inferior */
    bottom: 0; /* Ancla el footer al fondo */
    left: 0; /* Alinea el footer con el borde izquierdo */
    width: 100%; /* Asegura que el footer ocupe todo el ancho */
    background-color: #f9f9f9; /* Color de fondo del footer */
    border-top: 1px solid #ddd; /* Borde superior opcional */
    z-index: 10; /* Asegura que el footer esté detrás del contenido principal y el menú */
    padding: 1rem; /* Opcional: Añade relleno para una mejor apariencia */
    padding: 0.2rem; /* Reduce el relleno para hacer el footer más delgado */
    height: 35px; /* Ajusta la altura para hacerlo más delgado */
    line-height: 4px; /* Ajusta el alineamiento del texto dentro del footer */
  }
  .footer-image {
    margin-top: -1rem; /* Ajusta este valor para mover las imágenes más arriba */

  }

 /*  .v-navigation-drawer {
    z-index: 20;
    position: absolute;

}*/
</style>
