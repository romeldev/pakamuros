
<template>
    <v-card flat class="elevation-0 overflow-hidden" style="height: calc(100vh - 76px)" tile>
    <!-- <v-card outlined flat class="mx-auto"> -->
        <!-- <v-system-bar color="deep-purple darken-3"></v-system-bar> -->
        <v-app-bar
            color="obstetricia accent-0"
            dark height="70px"
        >
            <v-app-bar-nav-icon @click.stop="drawer = !drawer" icon="mdi-magnify">
                <v-icon>mdi-apps</v-icon>
            </v-app-bar-nav-icon>
            <!-- <v-btn icon small class="mr-2" dark title="Volver a ATENCIONES" @click="$router.push('/spa/enfermeria/atenciones')">
                <v-icon>mdi-arrow-left-bold</v-icon>
            </v-btn> DESCOMENTAR ESTO Y COMENTAR MDI-APPS -->
            <!-- <v-toolbar-title>ENFERMERIA</v-toolbar-title> -->

            <v-chip small label color="#FFF0E0" class="font-weight-bold;" style="color: #6E7B8B; font-weight: bold;">{{ atencion.IdCuenta }}</v-chip>

            <span class="ml-2 font-weight-bold">{{ descripcionPaciente }}</span>

            <v-spacer></v-spacer>

            <!-- Menú como botones en la barra -->
            <!-- <template v-for="(menu, key) in menus">
                <v-btn class="ma-0"
                    :key="key" fab dark
                    icon small
                    :title="menu.text"
                    :to="{ name: menu.path }"
                >
                    <v-icon>{{ menu.icon }}</v-icon>
                </v-btn>
            </template> DESCOMENTAR ESTO -->
            <!-- size tab app: {{  _heightCard  }} -->

            <v-btn icon title="Ir a la atención médica"  @click="goAtencionMed()">
                <v-avatar size="32">
                    <img src="/img/icon/doctor.png">
                </v-avatar>
            </v-btn>

        </v-app-bar>

        <v-navigation-drawer
            v-model="drawer"
            absolute
            temporary
        >
        <v-list
            nav
            dense
        >
            <v-list-item-group
                v-model="group"
                active-class="obstetricia"
            >
                <v-list-item
                    v-for="(menu, key) in menus"
                    :key="key"
                    :to="{ name: menu.path }"
                    router
                    exact
                >
                    <v-list-item-icon>
                        <v-icon >{{ menu.icon }}</v-icon>
                    </v-list-item-icon>
                    <v-list-item-title >{{ menu.text }}</v-list-item-title>
                </v-list-item>
            </v-list-item-group>
        </v-list>
        </v-navigation-drawer>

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
             { text: 'SIGNOS VITALES', path: 'obstetricia.atencion.signos', icon: 'mdi-heart-pulse' },
             { text: 'NOTAS DE OBSTETRICIA', path: 'obstetricia.atencion.notas', icon: 'mdi-clipboard-edit-outline' },
             { text: 'BALANCE HÍDRICO', path: 'obstetricia.atencion.balance-hidrico', icon: 'mdi-scale-balance' },

          //  { text: 'ESCALAS', path: 'enfermeria.atencion.escala-detalle', icon: 'mdi-ruler' },
            //{ text: 'DISP. MÉDICOS', path: 'enfermeria.atencion.dispositivos-medicos', icon: 'mdi-medical-bag' },
            // { text: 'GESTIÓN CAMAS', path: 'enfermeria.atencion.gestioncamas', icon: 'notranslate mdi mdi-bed theme--light' },
            // { text: 'KARDEX', path: 'externa.atencion.kardex', icon: 'mdi-table' },
            // { text: 'INSUMOS', path: 'enfermeria.atencion.insumos', icon: 'mdi-file-document-arrow-right-outline' },
            // { text: 'OTROS1', path: 'externa.atencion.interconsultas', icon: 'mdi-cube' },
            // { text: 'OTROS2', path: 'externa.atencion.interconsultas', icon: 'mdi-cube' },
        ],
    }),

    watch: {
        group () {
            this.drawer = false
        },
    },
    mounted() {
        const id = this.$route.params.id;
        this.$store.dispatch('obstetricia/atencion/fetchAtencion', id)
            .then(() => console.log(' Datos cargados en el padre'))
            .catch(err => console.error(' Error al cargar en el padre:', err));
    },

    computed: {
        ...mapState({
            atencion: (state) => state.obstetricia.atencion.atencion,
            paciente: (state) => state.obstetricia.atencion.paciente,
        }),

        ...mapGetters({
            estancia: 'obstetricia/atencion/GET_ESTANCIA_ACTUAL',
        }),

        descripcionPaciente() {
            let descripcion = '';
            if (this.paciente.ApellidosNombres) descripcion += this.paciente.ApellidosNombres;
            if (this.paciente.FechaNacimiento) descripcion += ` - ${this.edadEnAnios(this.paciente.FechaNacimiento)}`;

            if(this.estancia.Secuencia>=0) descripcion += ` (${this.estancia.Servicio})`

            return descripcion
        },

        _sizeBarMain() {
            return this.$vuetify.breakpoint.smAndDown? 56: 64
        },

        _sizeBarEnf() {
            return this.$vuetify.breakpoint.smAndDown? 56: 64
        },

        _heightCard() {
            return `height: calc(100vh - ${this._sizeBarMain}px - ${this._sizeBarEnf}px)`
        }
    },

    methods: {
        edadEnAnios(fecha) {
            let nacimiento = this.$moment(fecha);
            let hoy = this.$moment();
            let edad = hoy.diff(nacimiento, 'years');
            return edad + ' años';
        },

        goAtencionMed() {
            if(this.estancia?.Recibido) window.open(`/spa/emergencia/atencion/${this.atencion.IdAtencion}`, '_blank')
            else this.$toast('info','El Paciente todavía no ha sido recibido en el servicio')
        },
    },
}
</script>

<style scoped>
/* .v-list-item:hover::before {
  background-color: white !important;
} */


</style>
