<template>
  <v-app dark>
    <navegation-drawer-left
      :drawer.sync="drawer"
      :clipped.sync="clipped"
      :miniVariant.sync="miniVariant"
      :noAction.sync="noAction"
    ></navegation-drawer-left>
    <v-app-bar :clipped-left="clipped" fixed app>
      <v-app-bar-nav-icon @click.stop="drawer = !drawer" />
      <!--<v-btn icon @click.stop="miniVariant = !miniVariant">
                                  <v-icon>mdi-{{ `chevron-${miniVariant ? "right" : "left"}` }}</v-icon>
                              </v-btn>
                              <v-btn icon @click.stop="clipped = !clipped">
                                  <v-icon>mdi-application</v-icon>
                              </v-btn>-->
      <!--      <v-btn icon @click.stop="fixed = !fixed" disabled>-->
      <!--        <v-icon>mdi-minus</v-icon>-->
      <!--      </v-btn>-->
      <v-btn icon @click="$router.push({ name: 'home.logs' })">
        <v-icon>mdi-home</v-icon>
      </v-btn>
      <v-toolbar-title>
        <v-menu bottom offset-y>
          <template v-slot:activator="{ on, attrs }">
            <v-btn class="ma-2" v-bind="attrs" v-on="on" text>
              <v-icon left dark
                >{{
                  idUser == 4076
                    ? "mdi-heart-circle-outline"
                    : "mdi-account-circle-outline"
                }}
              </v-icon>
              {{ title }}
              <v-icon right dark> mdi-arrow-down-drop-circle-outline </v-icon>
            </v-btn>
          </template>
          <v-list>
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
                <v-icon light>mdi-power-standby</v-icon>
              </v-list-item-action>
              <v-list-item-title>Cerrar sesión</v-list-item-title>
            </v-list-item>
          </v-list>
        </v-menu>
        <v-menu bottom offset-y :value="showReports">
          <template v-slot:activator="{ on, attrs }">
            <v-btn
              class="ma-2"
              v-bind="attrs"
              v-on="on"
              @click="showReports = true"
              text
            >
              <v-icon left dark>mdi-file-document</v-icon>
              REPORTES
              <v-icon right dark> mdi-arrow-down-drop-circle-outline </v-icon>
            </v-btn>
          </template>
          <v-list>
            <v-menu
              top
              offset-x
              v-for="(grupo, i) in ReportGroups"
              :key="i"
              open-on-hover
            >
              <template v-slot:activator="{ on, attrs }">
                <v-list-item v-bind="attrs" v-on="on">
                  <!--                  <v-list-item-action>-->
                  <!--                    <v-icon light :color="grupo.color">{{ grupo.icon }}</v-icon>-->
                  <!--                  </v-list-item-action>-->
                  <v-list-item-title>
                    <v-icon light :color="grupo.color">{{ grupo.icon }}</v-icon>
                    {{ grupo.title }}
                  </v-list-item-title>
                </v-list-item>
              </template>
              <v-list dense>
                <v-list-item
                  v-for="(item, j) in grupo.items"
                  :key="j"
                  :to="item.to"
                  @click="showReports = false"
                  router
                  exact
                  v-if="canReportItem(item.clave)"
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
              </v-list>
            </v-menu>
          </v-list>
        </v-menu>
        <v-btn
          @click="changeTheme()"
          text
          :color="darkTheme === true ? 'warning' : ''"
        >
          <v-icon>
            {{ darkTheme === true ? "mdi-brightness-5" : "mdi-brightness-3" }}
          </v-icon>
          {{ themeMessage }}
        </v-btn>
      </v-toolbar-title>
      <v-spacer />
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
      <!--      <v-btn icon @click.stop="rightDrawer = !rightDrawer">
              <v-icon>mdi-menu</v-icon>
            </v-btn>-->
    </v-app-bar>
    <v-main>
      <div class="mx-2">
        <transition mode="out-in">
          <router-view />
        </transition>
      </div>
    </v-main>
    <!--    <navegation-drawer-right
          :right.sync="right"
          :rightDrawer.sync="rightDrawer"
          :showDialog.sync="showPassForm"
          :noAction.sync="noAction"
        ></navegation-drawer-right>-->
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
import navegationDrawerLeft from "./NavegationDraweLeft.vue";
// import NavegationDrawerRight from "./NavegationDrawerRight.vue";
import notifications from "./Notifications.vue";

export default {
  components: {
    passwordForm,
    navegationDrawerLeft,
    notifications,
    // NavegationDrawerRight,
  },
  props: ["user"],
  data() {
    return {
      darkTheme: false,
      clipped: false,
      returnPassForm: false,
      showReports: false,
      showPassForm: false,
      VueEnv: "development",
      LaravelEnv: "local",
      drawer: false,
      fixed: false,
      noAction: false,
      miniVariant: false,
      right: true,
      rightDrawer: false,
      title: "JOEL TORRES FARRO",
      idUser: null,
      ReportGroups: [
        {
          icon: "mdi-file-document",
          clave: "Estadistica",
          title: "Estadistica",
          color: "",
          items: [
            {
              icon: "mdi-file-document",
              title: "Egresos Hospitalarios",
              to: { name: "report.estadistica.egresosHosp" },
              clave: "ID_EgresosHospitalarios",
              color: "",
            },
          ],
        },
        {
          icon: "mdi-file-document",
          clave: "ARCHIVO CLINICO",
          title: "Archivo clínico",
          color: "",
          items: [
            {
              icon: "mdi-file-document",
              title: "Citas Solicitadas",
              to: { name: "report-hc-solicitudes" },
              clave: "ID_HCSOLICPORSERV",
              color: "",
            },
            {
              icon: "mdi-file-document",
              title: "Movimientos",
              to: { name: "hc.movimientos" },
              clave: "ID_HCSOLICPORSERV",
              color: "",
            },
          ],
        },
        {
          icon: "mdi-file-document",
          clave: "LABORATORIO",
          title: "Laboratorio",
          color: "",
          items: [
            {
              icon: "mdi-file-document",
              title: "Resultados por Servicios",
              to: { name: "laboratorio.reportes.resultados.servicio" },
              clave: "ID_LabTipoAnalisisResultados",
              color: "",
            },
            {
              icon: "mdi-file-document",
              title: "Producion por Área",
              to: { name: "laboratorio.reportes.produccion.area" },
              clave: "ID_LabProduccion",
              color: "",
            },
            {
              icon: "mdi-file-document",
              title: "Producion Diaria",
              to: { name: "laboratorio.reportes.produccion.diaria" },
              clave: "ID_LabProduccion",
              color: "",
            },
            {
              icon: "mdi-file-document",
              title: "Producion por Servicio",
              to: { name: "laboratorio.reportes.produccion.servicio" },
              clave: "ID_LabProduccion",
              color: "",
            },
            {
              icon: "mdi-file-document",
              title: "Examenes por Paciente",
              to: { name: "laboratorio.reportes.examen.paciente" },
              clave: "ID_LabProduccion",
              color: "",
            },
            {
              icon: "mdi-file-document",
              title: "Consolidado por Paciente",
              to: { name: "laboratorio.reportes.consolidado.mensual.paciente" },
              clave: "ID_LabProduccion",
              color: "",
            },
            {
              icon: "mdi-file-document",
              title: "Atenciones Diarias",
              to: { name: "lb.reportes.atencion.diaria" },
              clave: "ID_LabProduccion",
              color: "",
            },
          ],
        },

        {
          icon: "mdi-file-document",
          clave: "FARMACIA",
          title: "Farmacia",
          color: "",
          items: [
            {
              icon: "mdi-file-document",
              title: "ICI Diario",
              to: { name: "farmacia.reporte.ici_diario" },
              clave: "ID_FormatoICI",
              color: "",
            },
            {
              icon: "mdi-file-document",
              title: "ICI/IDI Mensual",
              to: { name: "farmacia.reporte.ici_mensual" },
              clave: "ID_FormatoICI",
              color: "",
            },
            {
              icon: "mdi-file-document",
              title: "Saldos por almacén",
              to: { name: "farmacia.reporte.saldo_almacen" },
              clave: "id_saldos",
              color: "",
            },
            {
              icon: "mdi-file-document",
              title: "Consumo por pac/diag",
              to: { name: "farmacia.reporte.consumo_diagnostico" },
              clave: "ID_ConsumoporNCuenta",
              color: "",
            },
            {
              icon: "mdi-file-document",
              title: "Consumo por cuenta",
              to: { name: "farmacia.reporte.consumo_cuenta" },
              clave: "ID_ConsumoporNCuenta",
              color: "",
            },
            {
              icon: "mdi-file-document",
              title: "Consumo de farmacias",
              to: { name: "farmacia.reporte.consumo_total_mensualizado" },
              clave: "id_saldos",
              color: "",
            },
            {
              icon: "mdi-file-document",
              title: "Notas Salida",
              to: { name: "farmacia.reporte.nota_salida" },
              clave: "id_saldos",
              color: "",
            },
            {
              icon: "mdi-file-document",
              title: "Movimientos",
              to: { name: "farmacia.reporte.movimiento.detallado" },
              clave: "ID_ConsumoporNCuenta",
              color: "",
            },
          ],
        },

        {
          icon: "mdi-file-document",
          clave: "HOSPITALIZACION",
          title: "Hospitalización",
          color: "",
          items: [
            {
              icon: "mdi-file-document",
              title: "Relación de camas",
              to: { name: "hospitalizacion.reporte.relacion_camas" },
              clave: "ID_HCamasH",
              color: "",
            },
            {
              icon: "mdi-file-document",
              title: "Cuentas sin Cod. Prestación",
              to: {
                name: "hospitalizacion.reporte.cuentas_sin_codigo_prestacion",
              },
              clave: "ID_IngresosHospitalarios",
              color: "",
            },
            {
              icon: "mdi-file-document",
              title: "Ingresos diarios",
              to: {
                name: "hospitalizacion.reporte.emergencia_hospitalizacion_diaria",
              },
              clave: "ID_IngresosHospitalarios",
              color: "",
            },
          ],
        },
      ],
    };
  },
  mounted() {
    /*this.$store.commit("SET_ADD_NOTIFICATION", {
              cant: 8,
              message: "Tienes ordenes pendientes",
            });*/
    const userEx = this.$store.getters.GET_USER;
    this.title = `${userEx.Nombres} ${userEx.ApellidoPaterno} ${userEx.ApellidoMaterno}`;
    this.idUser = userEx.IdEmpleado;
    this.title = this.title.toUpperCase();
    this.VueEnv = this.$store.getters.GET_ENV_VUE;
    this.LaravelEnv = this.$store.getters.GET_ENV_LARAVEL;
  },
  computed: {
    themeMessage() {
      return this.darkTheme === true ? "MODO DIA" : "MODO NOCHE";
    },
  },
  methods: {
    changeTheme() {
      this.$vuetify.theme.dark = !this.darkTheme;
      this.darkTheme = !this.darkTheme;
    },
    update() {
      axios
        .get("/cache/clear")
        .then((response) => {})
        .catch((error) => {
          //console.log(error.config);
        })
        .finally(() => {
          this.$router.replace({ query: null });
          window.location.href = window.location.href;
          //window.history.forward(1);
          // window.location.reload(true);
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
          window.location.href = window.location.href;
        })
        .catch((error) => {
          console.log(error.config);
        });
    },
  },
};
</script>
<style scoped>
.v-enter-active,
.v-leave-active {
  transition: opacity 0.3s;
}

.v-enter, .v-leave-to /* .fade-leave-active below version 2.1.8 */ {
  opacity: 0;
}
</style>
