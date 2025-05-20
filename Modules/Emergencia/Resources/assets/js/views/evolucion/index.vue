<template>
    <v-row>
        <v-col cols="12" md="4" lg="3">
            <v-card outlined>
                <v-card-subtitle class="d-flex py-2">
                    <v-icon left>mdi-chart-line-variant</v-icon>
                    <span><b>EVOLUCIONES</b></span>
                    <v-spacer></v-spacer>
                    <v-btn rounded class="ml-2 info" x-small @click="openNuevaEvolucion()"
                        v-if="evoluciones.length && !ateEmTieneAlta" :disabled="evolucionActual.SeHospitaliza == 'SI'">
                        <v-icon small>mdi-plus</v-icon>&nbsp;NUEVA
                    </v-btn>

                    <v-btn rounded class="emergencia" x-small @click="openNuevaEvolucion()"
                        v-if="evoluciones.length == 0 && !ateEmTieneAlta">
                        <v-icon small left>mdi-folder-open</v-icon> {{ esHospi ? 'EVOLUCIÓN' : 'HISTORIA' }}
                    </v-btn>


                    <EvolucionNueva ref="EvolucionNueva" @submited="handleEvolucionNueva" />
                </v-card-subtitle>
                <v-divider class="ma-0"></v-divider>

                <!-- <v-list dense  class="pa-0"> -->
                <v-list dense class="pa-0 overflow-y-auto"
                    :style="{ 'max-height': $vuetify.breakpoint.smAndDown ? '35vh' : '50vh' }">
                    <v-expansion-panels flat multiple v-model="expandedServices">
                        <template v-for="estancia in items">
                            <v-expansion-panel :key="`panel-${estancia.IdEstancia}`">
                                <v-expansion-panel-header class="py-0 px-0">
                                    <v-subheader class="pl-0 d-flex align-center">
                                        <v-icon small class="mr-2">{{ expandedServices.includes(estancia.IdEstancia) ?
                                            'mdi-chevron-down' : 'mdi-chevron-right' }}</v-icon>
                                        <b>{{ estancia.Servicio }}</b>
                                    </v-subheader>
                                </v-expansion-panel-header>
                                <v-expansion-panel-content class="pt-0">
                                    <v-list-item-group active-class="primary lighten-4">
                                        <template v-for="evolucion in estancia.evoluciones">
                                            <v-card :key="`card-${evolucion.IdEvolucion}`"
                                                :loading="navigationLoading && navigationIdEvolucion == evolucion.IdEvolucion"
                                                tile flat>
                                                <v-list-item :key="evolucion.IdEvolucion" router exact
                                                    :to="{ name: `emer.atencion.evolucion.${buttonName || 'consulta'}`, params: { IdEvolucion: evolucion.IdEvolucion } }"
                                                    style="text-decoration: none;">
                                                    <v-list-item-content>
                                                        <v-list-item-title class="d-flex">
                                                            {{ evolucion.Fecha | moment('DD/MM/YYYY HH:mm') }}
                                                            <v-spacer></v-spacer>
                                                            <v-chip x-small class="emergencia" dark
                                                                v-if="evolucion.IdEvolucion == $store.getters['emergencia/atencion/GET_EVOLUCION_CERO_ATENCION'](evolucion.IdAtencion).IdEvolucion && evolucion.IdTipoServicio != IdServicioHospi">Historia</v-chip>
                                                            <v-chip x-small class="ml-1" color="orange" dark
                                                                v-if="evolucion.GeneraEnfermedadActual">Enf.
                                                                Actual</v-chip>
                                                        </v-list-item-title>
                                                        <v-list-item-subtitle class="text--primary">
                                                            ID: {{ evolucion.IdEvolucion }}
                                                        </v-list-item-subtitle>
                                                        <v-list-item-subtitle>
                                                            {{ evolucion.Medico }}
                                                        </v-list-item-subtitle>
                                                    </v-list-item-content>
                                                </v-list-item>
                                            </v-card>
                                            <v-divider :key="`div2-${evolucion.IdEvolucion}`" class="ma-0"></v-divider>
                                        </template>
                                    </v-list-item-group>
                                </v-expansion-panel-content>
                            </v-expansion-panel>
                        </template>
                    </v-expansion-panels>
                </v-list>


            </v-card>
        </v-col>

        <!-- actions and content -->
        <v-col cols="12" md="8" lg="9">
            <v-row>
                <!-- Menu Evolucion -->
                <v-col cols="12" class="pt-0">
                    <TriajeEvolucion :triaje="signosVitales" />
                    <v-bottom-navigation dense v-model="btnNav" color="primary">
                        <template v-for="(menu, key) in menusFiltrados">
                            <v-btn v-if="isScreenWide" style="min-width: 60px;" :key="`btn-${key}`"
                                @click="navigateTo(menu.name)">
                                <span v-if="isScreenWide">{{ menu.title }}</span>
                                <v-icon>{{ menu.icon }}</v-icon>
                            </v-btn>

                            <v-tooltip :key="`tooltop-${key}`" bottom v-else>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn style="min-width: 40px;" v-bind="attrs" v-on="on"
                                        @click="navigateTo(menu.name)">
                                        <v-icon>{{ menu.icon }}</v-icon>
                                    </v-btn>
                                </template>
                                <span>{{ menu.title }}</span>
                            </v-tooltip>
                        </template>
                    </v-bottom-navigation>
                </v-col>
                <v-col cols="12">
                    <router-view />
                </v-col>
            </v-row>
        </v-col>
    </v-row>
</template>

<script>
import { mapGetters, mapState } from 'vuex'

import EvolucionNueva from './../../components/Evolucion/EvolucionNueva.vue'
import TriajeEvolucion from '../../components/Evolucion/TriajeEvolucion.vue';

export default {
    components: {
        EvolucionNueva,
        TriajeEvolucion
    },

    data() {
        return {
            selectedGroups: null,
            // comentario
            btnNav: null,
            expandedServices: [0], // Guarda los IDs de servicios expandidos

            menus: [
                { title: 'Atención', name: 'consulta', icon: 'mdi-clipboard-text-outline' },
                { title: 'Diagnósticoss', name: 'diagnosticos', icon: 'mdi-loupe' },
                { title: 'Procedimientos', name: 'procedimientos', icon: 'mdi-hammer-screwdriver' },
                { title: 'Medicamentos', name: 'recetas', icon: 'mdi-pill' },
                { title: 'Indicaciones', name: 'prescripcion', icon: 'mdi-prescription' },
                { title: 'Solicitudes', name: 'solicitudes', icon: 'mdi-ab-testing' },
                { title: 'Interconsultas', name: 'interconsultas', icon: 'mdi-handshake' },
                { title: 'Escalas', name: 'escalas', icon: 'mdi-ruler' },

            ],
            IdServicioHospi: 3,
            IdEvolucion: null,
        }
    },

    watch: {
        '$route.params.IdEvolucion': {
            immediate: true,
            handler: function (val) {
                this.IdEvolucion = val
            },
        }
    },

    mounted() {
        // const menuIndex = this.menus.findIndex((menu) => `emer.atencion.evolucion.${menu.name}` === this.$router.currentRoute.name)
        // this.btnNav = menuIndex || 0
        console.log('prueba', this.atencionPadre)
        const menuIndex = this.menusFiltrados.findIndex(menu => `emer.atencion.evolucion.${menu.name}` === this.$router.currentRoute.name);
        this.btnNav = menuIndex !== -1 ? menuIndex : 0;
    },

    computed: {
        buttonName() {
            return this.menus[this.btnNav]?.name || null
        },

        isScreenWide() {
            return this.$vuetify.breakpoint.width >= 700;
        },

        ...mapState({
            atencion: state => state.emergencia.atencion.atencion,
            atencionPadre: state => state.emergencia.atencion,
            evoluciones: state => state.emergencia.atencion.evoluciones,
            estancias: state => state.emergencia.atencion.estancias,
            estanciaActual: state => state.emergencia.atencion.estanciaActual,

            navigationLoading: state => state.config.navigationLoading,
            navigationIdEvolucion: state => state.config.navigationIdEvolucion,
            //emerhospi: state => state.emergencia.atencion.atencion.EmerHosp,
            estanciasEmerH: state => state.emergencia.atencion.atencion.EmerHosp?.Estancias,
            evolucionesEmerH: state => state.emergencia.atencion.atencion.EmerHosp?.Evoluciones
        }),
        menusFiltrados() {
            const estancia = this.atencionPadre.estancias?.[0];
            // Mostrar escalas
            const estanciasPermitidas = [179, 358, 365, 366,364, 191, 359, 360]
            if (estancia && !estanciasPermitidas.includes(estancia.IdServicio)) {
                return this.menus.filter(menu => menu.name !== 'escalas');
            }
            return this.menus;
        },

        ...mapGetters({
            evolucionCero: 'emergencia/atencion/GET_EVOLUCION_CERO',
            evolucionActual: 'emergencia/atencion/GET_EVOLUCION_ACTUAL',
        }),

        items() {

            return this.estancias.map(estancia => {
                return {
                    ...estancia,
                    evoluciones: this.evoluciones.filter(x => x.SecuenciaEstancia == estancia.Secuencia && x.IdAtencion == estancia.IdAtencion)
                }
            })

            /*return this.estancias.map(estancia => {
                return {
                    ...estancia,
                    evoluciones: this.evoluciones.filter(x => x.SecuenciaEstancia == estancia.Secuencia)
                }
            })*/
        },

        hasEvoluciones() {
            return this.evoluciones.length > 0
        },

        esHospi() {
            return this.estanciaActual.IdTipoServicio === this.IdServicioHospi
        },

        signosVitales() {
            const evolucion = this.evoluciones.find(x => x.IdEvolucion == this.IdEvolucion) || {}
            return evolucion.SignoVital
        }
    },

    methods: {


        navigateTo(name) {
            const routeName = `emer.atencion.evolucion.${name}`

            const currentRoute = this.$router.currentRoute
            // Comprueba si la ruta a la que intentas navegar es diferente de la ruta actual
            if (currentRoute.name !== routeName) {
                // Utiliza router.replace en lugar de router.push
                this.$router.replace({ name: routeName })
            }
        },

        openNuevaEvolucion() {
            const evolucion = {
                IdAtencion: this.atencion.IdAtencion,
                IdServicio: this.estanciaActual.IdServicio,
                IdMedico: null,
                SecuenciaEstancia: this.estanciaActual.Secuencia,
                Fecha: this.$moment().format('YYYY-MM-DDTHH:mm'),
            }

            this.$refs.EvolucionNueva.open(evolucion)
        },

        handleEvolucionNueva(data) {

            // Agregar evolucion al store de la atencion
            this.$store.commit('emergencia/atencion/ADD_EVOLUCION', data)

            this.btnNav = 0

            const config = {
                name: 'emer.atencion.evolucion.consulta',
                params: {
                    id: data.IdAtencion,
                    IdEvolucion: data.IdEvolucion,
                }
            }
            this.$router.replace(config)
        },

    }
}
</script>

<style></style>
