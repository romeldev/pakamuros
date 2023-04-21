<template>
    <v-row>
        <!-- menu -->
        <v-col cols="4">
            <v-card outlined>
                <v-card-subtitle class="d-flex py-2">
                    <v-icon left>mdi-chart-line-variant</v-icon>
                    <span>EVOLUCIONES</span>
                    <v-spacer></v-spacer>
                    <v-btn rounded class="ml-3" x-small color="primary" @click="openNuevaEvolucion()">
                        <v-icon small left>mdi-plus</v-icon> Nuevo
                    </v-btn>
                    <EvolucionNueva ref="EvolucionNueva" />
                </v-card-subtitle>

                <v-list>
                    <v-list-group
                        v-for="(item, key) in items"
                        :key="key"
                        v-model="item.active"
                        :prepend-icon="item.action"
                        no-action
                    >
                        <template v-slot:activator>
                            <v-list-item-content>
                                <v-list-item-title>{{ item.Servicio }}</v-list-item-title>
                            </v-list-item-content>
                        </template>

                        <template v-for="(evolucion, key) in item.evoluciones">

                            <v-list-item
                                :key="evolucion.IdEvolucion"
                                router
                                exact
                                :to="{ name: `emer.atencion.evolucion.${buttonName || 'consulta'}`, params: { IdEvolucion: evolucion.IdEvolucion } }"

                            >
                                <!-- <v-list-item-content >
                                    <v-list-item-title>
                                        {{ evolucion.Fecha | moment('DD/MM/YYYY HH:mm A') }}
                                    </v-list-item-title>
                                </v-list-item-content> -->
                            </v-list-item>
                            
                            <v-progress-linear
                                :key="key"
                                indeterminate color="yellow darken-2"
                                v-if="navigationLoading && navigationIdEvolucion==evolucion.IdEvolucion"
                            ></v-progress-linear>
                        </template>
                    </v-list-group>
                </v-list>
            </v-card>
        </v-col>

        <!-- actions and content -->
        <v-col cols="8">
            <v-row>
                <v-col cols="12">
                    <v-btn-toggle 
                        v-model="buttonIndex"
                        mandatory
                        >
                        <v-btn v-for="(button, key) in buttons"
                            :key="key"
                            :to="{name: `emer.atencion.evolucion.${button.name}`, params:{ IdEvolucion: $route.params.IdEvolucion } }"
                            router
                            :disabled="$route.params.IdEvolucion==0"
                        >
                            <v-icon>{{ button.icon }}</v-icon>
                        </v-btn>

                    </v-btn-toggle>
                    <!-- btnName: {{ buttonName }} -->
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

export default {
    components: {
        EvolucionNueva
    },

    data() {
        return {

            selectedGroups: null,

            buttonIndex: null,

            buttons: [
                { title: 'Atencion', name: 'consulta', icon: 'mdi-information' },
                { title: 'Diagnosticos', name: 'diagnosticos', icon: 'mdi-emoticon-sick-outline' },
                { title: 'Prescripcion', name: 'prescripcion', icon: 'mdi-prescription' },
                { title: 'Dietas', name: 'dietas', icon: 'mdi-food' },
                { title: 'Medicamentos', name: 'recetas', icon: 'mdi-pill' },
                { title: 'Solicitudes', name: 'solicitudes', icon: 'mdi-ab-testing' },
                { title: 'Interconsultas', name: 'interconsultas', icon: 'mdi-handshake' },
            ],
        }
    },

    computed: {
        buttonName() {
            return this.buttons[this.buttonIndex]?.name || null
        },

        ...mapState({
            atencion: state => state.emergencia.atencion.atencion,
            evoluciones: state => state.emergencia.atencion.atencion.Evoluciones,
            estancias: state => state.emergencia.atencion.atencion.Estancias,

            navigationLoading: state => state.config.navigationLoading,
            navigationIdEvolucion: state => state.config.navigationIdEvolucion,
        }),

        ...mapGetters({
            estanciaActual: 'emergencia/atencion/GET_ESTANCIA_ACTUAL',
        }),

        items() {
            return this.estancias.map(estancia => {
                return {
                    ...estancia,
                    evoluciones: this.evoluciones.filter(x => x.SecuenciaEstancia == estancia.Secuencia)
                }
            })
        },
    },

    methods: {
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
    }
}
</script>

<style>

</style>
