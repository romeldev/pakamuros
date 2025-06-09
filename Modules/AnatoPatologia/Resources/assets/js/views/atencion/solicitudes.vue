<template>

    <v-card flat>
        <div class="text-center">
            <v-btn-toggle borderless v-model="tab">
                <!-- Botón filiacion -->
                <v-tooltip bottom>
                    <template v-slot:activator="{ on, attrs }">
                        <v-btn value="filiacion" v-bind="attrs" v-on="on" :color="tab === 'filiacion' ? 'cyan' : ''">
                            <v-icon :left="!$vuetify.breakpoint.xsOnly && tab === 'filiacion'" :color="tab === 'filiacion' ? 'white' : 'black'">
                                mdi-account-file-text
                            </v-icon>
                            <span class="white--text" v-if="!$vuetify.breakpoint.xsOnly && tab === 'filiacion'">
                                FILIACIÓN
                            </span>
                        </v-btn>
                    </template>
                    <span v-if="tab !== 'filiacion' || $vuetify.breakpoint.xsOnly">
                        FILIACIÓN
                    </span>
                </v-tooltip>
                <!-- Botón Solicitudes -->
                <v-tooltip bottom>
                    <template v-slot:activator="{ on, attrs }">
                        <v-btn value="solicitudes" v-bind="attrs" v-on="on" :color="tab === 'solicitudes' ? 'primary' : ''">
                            <v-icon :left="!$vuetify.breakpoint.xsOnly && tab === 'solicitudes'" :color="tab === 'solicitudes' ? 'white' : 'black'">
                                mdi-file-document-arrow-right
                            </v-icon>
                            <span class="white--text" v-if="!$vuetify.breakpoint.xsOnly && tab === 'solicitudes'">
                                SOLICITUDES
                            </span>
                        </v-btn>
                    </template>
                    <span v-if="tab !== 'solicitudes' || $vuetify.breakpoint.xsOnly">
                        SOLICITUDES
                    </span>
                </v-tooltip>

                <!-- Botón Procesamientos -->
                <v-tooltip bottom>
                    <template v-slot:activator="{ on, attrs }">
                        <v-btn value="procesamientos" v-bind="attrs" v-on="on" :color="tab === 'procesamientos' ? 'warning' : ''">
                            <v-icon :left="!$vuetify.breakpoint.xsOnly && tab === 'procesamientos'" :color="tab === 'procesamientos' ? 'white' : 'black'">
                                mdi-content-cut
                            </v-icon>
                            <span class="white--text" v-if="!$vuetify.breakpoint.xsOnly && tab === 'procesamientos'">
                                PROCESAMIENTOS
                            </span>
                        </v-btn>
                    </template>
                    <span v-if="tab !== 'procesamientos' || $vuetify.breakpoint.xsOnly">
                        PROCESAMIENTOS
                    </span>
                </v-tooltip>

                <!-- Botón Resultados -->
                <v-tooltip bottom>
                    <template v-slot:activator="{ on, attrs }">
                        <v-btn value="resultados" v-bind="attrs" v-on="on" :color="tab === 'resultados' ? 'success' : ''">
                            <v-icon :left="!$vuetify.breakpoint.xsOnly && tab === 'resultados'" :color="tab === 'resultados' ? 'white' : 'black'">
                                mdi-file-sign
                            </v-icon>
                            <span class="white--text" v-if="!$vuetify.breakpoint.xsOnly && tab === 'resultados'">
                                RESULTADOS
                            </span>
                        </v-btn>
                    </template>
                    <span v-if="tab !== 'resultados' || $vuetify.breakpoint.xsOnly">
                        RESULTADOS
                    </span>
                </v-tooltip>

                <template v-if="atencion.ServicioEsAP == 1">
                <!-- Botón Procedimientos -->
                <v-tooltip bottom>
                    <template v-slot:activator="{ on, attrs }">
                        <v-btn value="procedimientos" v-bind="attrs" v-on="on" :color="tab === 'procedimientos' ? 'indigo' : ''">
                            <v-icon :left="!$vuetify.breakpoint.xsOnly && tab === 'procedimientos'" :color="tab === 'procedimientos' ? 'white' : 'black'">
                                mdi-tools
                            </v-icon>
                            <span class="white--text" v-if="!$vuetify.breakpoint.xsOnly && tab === 'procedimientos'">
                                PROCEDIMIENTOS
                            </span>
                        </v-btn>
                    </template>
                    <span v-if="tab !== 'procedimientos' || $vuetify.breakpoint.xsOnly">
                        PROCEDIMIENTOS
                    </span>
                </v-tooltip>

                <!-- Botón Egreso -->
                <v-tooltip bottom>
                    <template v-slot:activator="{ on, attrs }">
                        <v-btn value="egreso" v-bind="attrs" v-on="on" :color="tab === 'egreso' ? 'red' : ''">
                            <v-icon :left="!$vuetify.breakpoint.xsOnly && tab === 'egreso'" :color="tab === 'egreso' ? 'white' : 'black'">
                                mdi-door-open
                            </v-icon>
                            <span class="white--text" v-if="!$vuetify.breakpoint.xsOnly && tab === 'egreso'">
                                EGRESO
                            </span>
                        </v-btn>
                    </template>
                    <span v-if="tab !== 'egreso' || $vuetify.breakpoint.xsOnly">
                        EGRESO
                    </span>
                </v-tooltip>
                </template>
            </v-btn-toggle>
        </div>
        <div class="mt-3">
            <Filiacion v-if="tab === 'filiacion'"
                :IdAtencion="atencion.IdAtencion"
                :Atencion="atencion"
            />
            <Solicitudes v-show="tab === 'solicitudes'"
                :IdAtencion="atencion.IdAtencion"
                :Atencion="atencion"
            />

            <Procesamientos v-show="tab === 'procesamientos'"
                :IdAtencion="atencion.IdAtencion"
                :Atencion="atencion"
            />
            <Resultados v-show="tab === 'resultados'"
                :IdAtencion="atencion.IdAtencion"
                :Atencion="atencion"
            />
            <template v-if="atencion.ServicioEsAP == 1">
                <Procedimientos v-show="tab === 'procedimientos'"
                    :IdAtencion="atencion.IdAtencion"
                    :Atencion="atencion"
                />
                <Egreso v-show="tab === 'egreso'"
                    :IdAtencion="atencion.IdAtencion"
                    :Atencion="atencion"
                />
            </template>
        </div>
    </v-card>
</template>

<script>
import Filiacion from './filiacion.vue'
import Solicitudes from '../../components/Solicitudes/Index.vue'
import Procesamientos from './procesamientos.vue'
import Resultados from '../../components/Resultados/Index.vue'
import Procedimientos from './procedimientos.vue'
import Egreso from './egreso.vue'

import {mapState} from 'vuex'

export default {
    components: {
        Filiacion,
        Solicitudes,
        Procesamientos,
        Resultados,
        Procedimientos,
        Egreso
    },

    data() {
        return {
            tab: 'filiacion',
            estanciasX : [],
        }
    },

    mounted(){
        this.estanciasX = structuredClone(this.estancias)
    },

    computed: {
        ...mapState({
            atencion: (state) => state.anatopatologia.atencion.atencion,
            estancia: (state) => state.anatopatologia.atencion.atencion?.EstanciaActual || {},
            estancias: (state) => state.anatopatologia.atencion.atencion.Estancias,
            emerHosp: (state) => state.anatopatologia.atencion.atencion.EmerHosp,
        }),

        _estancias(){
            if(this.emerHosp){
                //this.estanciasCopy.push(...this.emerHosp.Estancias.filter( item => !estancias.includes(item)))
                this.estanciasX.sort((a, b) => b.IdEstancia - a.IdEstancia || b.Secuencia - a.Secuencia)
            }
            return this.estanciasX.filter(estancia => estancia.TieneSignos > 0)
        }
    },
    methods: {
        // irAEgreso() {
        //     // Navegar a la ruta de egreso con el ID de atención
        //     this.$router.push(`/spa/externa/atencion/${this.atencion.IdAtencion}/procedimientos`);
            
        //     // Opcional: Cambiar la pestaña activa
        //     this.tab = 'egreso';
        // }
    }

}
</script>

<style>

</style>
