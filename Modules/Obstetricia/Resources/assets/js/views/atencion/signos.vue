<template>
    <v-card flat>
        <div>
            <v-btn-toggle
                borderless
                v-model="tab"
            >
                <v-btn value="sv">
                    <v-icon :left="!$vuetify.breakpoint.smAndDown">mdi-heart-pulse</v-icon>
                    <span class="hidden-sm-and-down">SIGNOS VITALES</span>
                </v-btn>

                <v-btn value="egresos24">
                    <v-icon :left="!$vuetify.breakpoint.smAndDown">mdi-water-minus</v-icon>
                    <span class="hidden-sm-and-down">EGRESOS 24H</span>

                </v-btn>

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
                        <span class="hidden-sm-and-down">Grafica</span>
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
        this.estanciasX = structuredClone(this.estancias)
    },

    computed: {
        ...mapState({
            atencion: (state) => state.obstetricia.atencion.atencion,
            estancia: (state) => state.obstetricia.atencion.atencion?.EstanciaActual || {},
            estancias: (state) => state.obstetricia.atencion.atencion.Estancias,
            emerHosp: (state) => state.obstetricia.atencion.atencion.EmerHosp,
        }),

        _estancias(){
            if(this.emerHosp){
                //this.estanciasCopy.push(...this.emerHosp.Estancias.filter( item => !estancias.includes(item))) TieneSignosObs
                this.estanciasX.sort((a, b) => b.IdEstancia - a.IdEstancia || b.Secuencia - a.Secuencia)
            }
          //  return this.estanciasX.filter(estancia => estancia.TieneSignos > 0)
            return this.estanciasX.filter(estancia => estancia.TieneSignosObs > 0)
        }
    },

    methods: {
        goGraficaSV(estancia) {
            let IdAtencion = estancia ? estancia.IdAtencion : this.atencion.IdAtencion
            const path = `/obstetricia/grafica-sv?IdAtencion=${IdAtencion}&IdEstancia=${estancia?.IdEstancia ?? 0}`
            window.open(path, '_blank')
        },

        submited(event){
            const estancia = this.estanciasX.find(estancia => estancia.IdEstancia == event.item.IdEstancia)
            if(event.action == 'create'){
               // estancia.TieneSignos = estancia.TieneSignos + 1
                estancia.TieneSignosObs = estancia.TieneSignosObs + 1
            }else  estancia.TieneSignosObs = estancia.TieneSignosObs - 1

            const index = this.estanciasX.findIndex(x => x.IdEstancia == estancia.IdEstancia)
            if(index >= 0) this.estanciasX.splice(index, 1, estancia)

        }
    }
}
</script>

<style>

</style>
