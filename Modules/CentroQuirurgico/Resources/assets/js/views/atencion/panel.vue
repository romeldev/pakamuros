<template>
    <v-card flat>
        <v-card-subtitle class=" white--text" dark style="background-color: #54956f;">
            <v-row no-gutters>
                <v-col cols="12" class="d-flex">
                    <v-btn icon small class="mr-2" dark title="Volver" @click="$router.go(-1)">
                        <v-icon>mdi-arrow-left-bold</v-icon>
                    </v-btn>

                    <v-chip class="custom-chip mr-3" small  label title="cuenta" elevation="15">
                        <v-icon left>
                            mdi-cash
                        </v-icon>
                        <b>{{atencion.IdCuenta}}</b>
                    </v-chip>

                    <span class="mr-3">{{ paciente.ApellidosNombres }}</span>

                    <span class="mr-3">({{ atencion.FuenteFinanciamiento }})</span>
                    
                    <span>({{atencion.ServicioIngreso }})</span>
            

                    <v-spacer></v-spacer>
                    <v-btn 
                        icon 
                        small 
                        class="white--text" 
                        dark 
                        @click="navigateTo('emer.atencion.derivacion')"
                    >
                        <v-icon>mdi-swap-horizontal</v-icon>
                    </v-btn>
                    <v-btn 
                        icon 
                        small 
                        class="white--text" 
                        dark 
                        @click="navigateTo('emer.atencion.egreso')"
                    >
                        <v-icon>mdi-door-open</v-icon>
                    </v-btn>
                   
                    <!-- <SignoVital :IdAtencion="atencion.IdAtencion" ref="SignoVital" /> -->
                    <!-- <v-btn v-if="_estancias.length < 2" large depressed class="ml-5"
                        @click="goGraficaSV(_estancias[0])">
                        <v-icon :left="!$vuetify.breakpoint.smAndDown">mdi-chart-line</v-icon>
                        <span class="hidden-sm-and-down">Gráfica</span>
                    </v-btn> -->

                </v-col>
            </v-row>
        </v-card-subtitle>

        <v-bottom-navigation dense v-model="btnNav" color="cqx">
            <template v-for="(menu, key ) in menus">
                <v-btn v-if="!$vuetify.breakpoint.smAndDown" :key="`btn-${key}`" @click="navigateTo(menu.path)">
                    <span v-if="!$vuetify.breakpoint.smAndDown">{{ menu.text }}</span>
                    <v-icon>{{ menu.icon }}</v-icon>
                </v-btn>

                <v-tooltip :key="`tooltop-${key}`" bottom v-else>
                    <template v-slot:activator="{ on, attrs }">
                        <v-btn v-bind="attrs" v-on="on" @click="navigateTo(menu.path)">
                            <v-icon>{{ menu.icon }}</v-icon>
                        </v-btn>
                    </template>
                    <span>{{menu.text}}</span>
                </v-tooltip>
            </template>
        </v-bottom-navigation>

        <v-card-text class="pt-3 px-3">
            <router-view  />
        </v-card-text>

    </v-card>
</template>

<script>
import { mapState } from 'vuex'
//import Historial from '../../../../../../ConsultaExterna/Resources/assets/js/components/Consulta/Historial.vue';
//import SignoVital from '../../components/ReporteAnestesiologo/SignoVitalForm.vue'
import Recetas from '../../../../../../ConsultaExterna/Resources/assets/js/components/Receta/RecetaForm.vue';
//import Estancia from  '../atencion/derivacion.vue'
//import Laboratorio from  '../../components/Laboratorio/LaboratorioList.vue'
//import Laboratorio from  '../../../../../../Emergencia/Resources/assets/js/components/Panel/'





export default {
    components: {
       
     //   SignoVital,
      //  Estancia
        // Laboratorio
    },
    data() {
        return {
            btnNav: null,
            drawer: false,
            group: null,
            estanciasX : [],

            menus: [
                { text: 'Filiación', path: 'cqx.atencion.filiacion', icon: 'mdi-card-account-details-outline' },
                { text: 'Anestesiologo', path: 'cqx.atencion.anestesiologo', icon: 'mdi-medical-bag' },
                { text: 'Cirujano', path: 'cqx.atencion.cirujano', icon: 'mdi-knife' },
                { text: 'Enfermeria', path: 'cqx.atencion.enfermeria', icon: 'mdi-face-mask' },
              //  { text: 'DERIVACION', path: 'cqx.atencion.derivacion', icon: 'mdi-swap-horizontal' },
              //  { text: 'EGRESO', path: 'emer.atencion.egreso', icon: 'mdi-door-open' },
                // { text: 'URPA', path: 'cqx.atencion.urpa', icon: 'mdi-bed-clock' },
            ],
        }
    },

    mounted() {
        const menuIndex = this.menus.findIndex((menu) => menu.path === this.$router.currentRoute.name)
        this.btnNav = menuIndex || 0
        this.estanciasX = structuredClone(this.estancias)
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
        goGraficaSV(estancia) {
            let IdAtencion = estancia ? estancia.IdAtencion : this.atencion.IdAtencion
            const path = `/cqx/grafica-sv?IdAtencion=${IdAtencion}&IdEstancia=${estancia?.IdEstancia ?? 0}`
            window.open(path, '_blank')
        },
    },

    computed: {
        ...mapState({
            atencion: (state) => state.cqx.atencion.data,
            paciente: (state) => state.cqx.atencion.data.Paciente || {},
            emerHosp: (state) => state.enfermeria.atencion.atencion.EmerHosp,
        }),

        tieneAlta() {
            return false
        },
        _estancias() {
            if (this.emerHosp) {
                this.estanciasX = this.estanciasX || []; // Si es undefined, lo inicializa como un array vacío
                this.estanciasX.sort((a, b) => b.IdEstancia - a.IdEstancia || b.Secuencia - a.Secuencia);
            }
            return (this.estanciasX || []).filter(estancia => estancia.TieneSignos > 0);
        }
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
    .custom-chip {
        /* Color más oscuro con degradado */
        color: #12502b;
        /* Texto en blanco */
        box-shadow:
            0px 4px 8px rgba(0, 0, 0, 0.4),
            /* Sombra fuerte */
            inset 0px 2px 4px rgba(255, 255, 255, 0.2);
        /* Luz interna */
        border: 2px solid rgba(255, 255, 255, 0.2);
        /* Borde con brillo */
        border-radius: 10px;
        /* Bordes redondeados */
        transition: all 0.3s ease-in-out;
    }

    /* Efecto flotante al pasar el mouse */
    .custom-chip:hover {
        transform: translateY(-3px);
        box-shadow:
            0px 6px 12px rgba(187, 11, 11, 0.5),
            inset 0px 2px 5px rgba(233, 71, 71, 0.3);
    }
</style>
