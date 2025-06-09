<template>
    <v-card flat>
        <v-card-subtitle class=" white--text" dark style="background-color: #54956f;">
            <v-row no-gutters>
                <v-col cols="12" class="d-flex">
                    <v-btn icon small class="mr-2" dark title="Volver" @click="$router.go(-1)">
                        <v-icon>mdi-arrow-left-bold</v-icon>
                    </v-btn>

                    <v-chip class="custom-chip mr-3" small label title="cuenta" elevation="15">
                        <v-icon left>
                            mdi-cash
                        </v-icon>
                        <b>{{ atencion.IdCuenta }}</b>
                    </v-chip>

                    <span class="mr-3">{{ paciente.ApellidosNombres }}</span>

                    <span class="mr-3">({{ atencion.FuenteFinanciamiento }})</span>

                    <!-- <span>({{ atencion.ServicioIngreso }})</span> -->
                    <span>({{ atencion.ServicioEgreso }})</span>
                    <!-- <v-alert v-if="!atencion.Recibido" type="error" dense outlined border="left" class="my-2">
                        El paciente debe ser recibido antes de ingresar a la sección de anestesiólogo, cirujano y
                        enfermería.
                    </v-alert> -->
                    <v-spacer></v-spacer>
                    <!-- <v-chip v-if="!atencion.Recibido"  class="custom-chip mr-3 blinking-chip" label color="warning" text-color="black">
                        ⚠️ <span class="big-text">¡Debe recibir al paciente!</span>
                    </v-chip> -->



                    <v-spacer></v-spacer>
                    <v-btn icon small class="white--text" dark @click="navigateTo('emer.atencion.derivacion')">
                        <v-icon>mdi-swap-horizontal</v-icon>
                    </v-btn>
                    <v-btn icon small class="white--text" dark @click="navigateTo('emer.atencion.egreso')">
                        <v-icon>mdi-door-open</v-icon>
                    </v-btn>

                </v-col>
            </v-row>
        </v-card-subtitle>
        <!-- 
        <v-btn v-if="!$vuetify.breakpoint.smAndDown" :key="`btn-${key}`" @click="navigateTo(menu.path)">
                    <span v-if="!$vuetify.breakpoint.smAndDown">{{ menu.text }}</span>
                    <v-icon>{{ menu.icon }}</v-icon>
                </v-btn> -->

        <!-- <v-bottom-navigation dense v-model="btnNav" color="cqx">
            <template v-for="(menu, key) in menus">
                <v-btn v-if="!$vuetify.breakpoint.smAndDown" :key="`btn-${key}`"
                    :disabled="!is_recibido && ['cqx.atencion.anestesiologo', 'cqx.atencion.cirujano', 'cqx.atencion.enfermeria'].includes(menu.path)"
                    @click="navigateTo(menu.path)">
                    <span v-if="!$vuetify.breakpoint.smAndDown">{{ menu.text }}</span>
                    <v-icon>{{ menu.icon }}</v-icon>
                </v-btn>
            </template>
        </v-bottom-navigation> -->

        <v-bottom-navigation dense v-model="btnNav" color="cqx">
            <template v-for="(menu, key) in menus">
                <v-btn :key="`btn-${key}`"
                    :disabled="!is_recibido && ['cqx.atencion.anestesiologo', 'cqx.atencion.cirujano', 'cqx.atencion.enfermeria'].includes(menu.path)"
                    @click="navigateTo(menu.path)">
                    <v-icon>{{ menu.icon }}</v-icon>
                    <!-- Solo mostrar texto si no estamos en pantallas pequeñas -->
                    <span v-if="!$vuetify.breakpoint.smAndDown">{{ menu.text }}</span>
                </v-btn>
            </template>
        </v-bottom-navigation>

        <v-card-text class="pt-3 px-3">
            <router-view />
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
            estanciasX: [],
            IdCuenta: null,
            is_recibido: null,

            menus: [
                { text: 'Filiación', path: 'cqx.atencion.filiacion', icon: 'mdi-card-account-details-outline' },
                { text: 'Anestesiólogo', path: 'cqx.atencion.anestesiologo', icon: 'mdi-medical-bag' },
                { text: 'Cirujano', path: 'cqx.atencion.cirujano', icon: 'mdi-knife' },
                { text: 'Enfermería', path: 'cqx.atencion.enfermeria', icon: 'mdi-face-mask' },
                //  { text: 'DERIVACION', path: 'cqx.atencion.derivacion', icon: 'mdi-swap-horizontal' },
                //  { text: 'EGRESO', path: 'emer.atencion.egreso', icon: 'mdi-door-open' },
                // { text: 'URPA', path: 'cqx.atencion.urpa', icon: 'mdi-bed-clock' },
            ],
        }
    },

    mounted() {
        const id = this.$route.params.id;


        const menuIndex = this.menus.findIndex((menu) => menu.path === this.$router.currentRoute.name)
        this.btnNav = menuIndex || 0
        this.estanciasX = structuredClone(this.estancias)
    },

    methods: {
        // async cargarAtencion() {
        //     const IdAtencion = this.$route.params.id;

        //     if (!IdAtencion) return;

        //     try {
        //         await this.$store.dispatch('cqx/atencion/fetchData', IdAtencion);
        //         console.log("atencionpanel:", this.atencion);

        //         this.IdCuenta = IdAtencion;

        //     } catch (error) {
        //         console.error('❌ Error al cargar atención:', error.message);
        //     }
        // },
        async cargarAtencion() {
            const IdAtencion = this.$route.params.id;

            if (!IdAtencion) return;

            try {
                await this.$store.dispatch('cqx/atencion/fetchData', IdAtencion);
               // console.log("atencionpanel:", this.atencion);

                this.IdCuenta = IdAtencion;
                this.is_recibido = this.atencion.Recibido

            } catch (error) {
                console.error(' Error al cargar atención:', error.message);
            }
        },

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
        '$route.params.id': {
            immediate: true,
            handler(newId) {
                //   console.log(' cambio de ID detectado:', newId)
                this.cargarAtencion();
            }
        },
        group() {
            this.drawer = false
        },
    },
}
</script>

<style scoped>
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
.blinking-chip {
  animation: blink 1s infinite;
}

@keyframes blink {
  50% {
    opacity: 0.5;
  }
}

.big-text {
  font-size: 1.1rem; /* Puedes subir a 1.3rem o más si quieres */
  font-weight: bold;
}
</style>
