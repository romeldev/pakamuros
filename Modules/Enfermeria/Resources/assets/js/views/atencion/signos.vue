<template>

    <v-card flat>
        <div>
            <v-btn-toggle borderless v-model="tab">
                <!-- Botón Signos Vitales -->
                <v-tooltip bottom>
                    <template v-slot:activator="{ on, attrs }">
                        <v-btn value="sv" v-bind="attrs" v-on="on">
                            <v-icon :left="!$vuetify.breakpoint.xsOnly && tab === 'sv'">
                                mdi-heart-pulse
                            </v-icon>
                            <span v-if="!$vuetify.breakpoint.xsOnly && tab === 'sv'">
                                SIGNOS VITALES
                            </span>
                        </v-btn>
                    </template>
                    <span v-if="tab !== 'sv' || $vuetify.breakpoint.xsOnly">
                        SIGNOS VITALES
                    </span>
                </v-tooltip>

                <!-- Botón Egresos 24H -->
                <v-tooltip bottom>
                    <template v-slot:activator="{ on, attrs }">
                        <v-btn value="egresos24" v-bind="attrs" v-on="on">
                            <v-icon :left="!$vuetify.breakpoint.xsOnly && tab === 'egresos24'">
                                mdi-water-minus
                            </v-icon>
                            <span v-if="!$vuetify.breakpoint.xsOnly && tab === 'egresos24'">
                                EGRESOS 24H
                            </span>
                        </v-btn>
                    </template>
                    <span v-if="tab !== 'egresos24' || $vuetify.breakpoint.xsOnly">
                        EGRESOS 24H
                    </span>
                </v-tooltip>
            </v-btn-toggle>

            <v-btn v-if="_estancias.length < 2"
                large depressed class="ml-5 mt-n2"
                @click="goGraficaSV(_estancias[0])">
                <v-icon :left="!$vuetify.breakpoint.smAndDown">mdi-chart-line</v-icon>
                <span class="hidden-sm-and-down">Gráfica</span>
            </v-btn>

            <v-menu bottom offset-y v-else>
                <template v-slot:activator="{ on, attrs }">
                    <v-btn large depressed class="ml-5 mt-n2" v-bind="attrs"
                    v-on="on">
                        <v-icon :left="!$vuetify.breakpoint.smAndDown">mdi-chart-line</v-icon>
                        <span class="hidden-sm-and-down">Gráfica</span>
                    </v-btn>

                </template>
                <v-list dense>
                <v-list-item
                    v-for="(estancia, index) in _estancias"
                    :key="index"
                    @click="goGraficaSV(estancia)"
                >
                    <v-list-item-title>
                        {{ estancia.Servicio }}
                    </v-list-item-title>
                </v-list-item>
                </v-list>
            </v-menu>

        </div>
        <div class="mt-3">
            <SingosVitales v-show="tab === 'sv'"
                :IdAtencion="atencion.IdAtencion"
                :Atencion="atencion"
                @submited="submited"
            />

            <Egresos24 v-show="tab === 'egresos24'"
                :IdAtencion="atencion.IdAtencion"
                :IdEstancia="estancia.IdEstancia"
                :Atencion="atencion"
            />
        </div>
    </v-card>
</template>

<script>
import SingosVitales from './../../components/SignoVital/Index.vue'
import Egresos24 from './../../components/Egreso24/Index.vue'

import {mapState} from 'vuex'

export default {
    components: {
        SingosVitales,
        Egresos24,
    },

    data() {
        return {
            tab: 'sv',
            estanciasX : [],
        }
    },

    mounted(){
        //console.log('log::'+JSON.stringify(this.emerHosp))
        
        this.estanciasX = structuredClone(this.estancias)
    },

    computed: {
        ...mapState({
            atencion: (state) => state.enfermeria.atencion.atencion,
            estancia: (state) => state.enfermeria.atencion.atencion?.EstanciaActual || {},
            estancias: (state) => state.enfermeria.atencion.atencion.Estancias,
            emerHosp: (state) => state.enfermeria.atencion.atencion.EmerHosp,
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
        goGraficaSV(estancia) {
            let IdAtencion = estancia ? estancia.IdAtencion : this.atencion.IdAtencion
            const path = `/enfermeria/grafica-sv?IdAtencion=${IdAtencion}&IdEstancia=${estancia?.IdEstancia ?? 0}`
            window.open(path, '_blank')
        },

        submited(event){
            const estancia = this.estanciasX.find(estancia => estancia.IdEstancia == event.item.IdEstancia)
            if(event.action == 'create'){
                estancia.TieneSignos = estancia.TieneSignos + 1
            }else  estancia.TieneSignos = estancia.TieneSignos - 1

            const index = this.estanciasX.findIndex(x => x.IdEstancia == estancia.IdEstancia)
            if(index >= 0) this.estanciasX.splice(index, 1, estancia)

        }
    }
}
</script>

<style>

</style>
