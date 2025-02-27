<template>

    <v-card flat>
        <div class="text-center">
            <v-btn-toggle
                borderless
                v-model="tab"
            >
                <v-btn value="solicitudes" :color="tab === 'solicitudes' ? 'primary' : ''" :style="{ color: tab === 'solicitudes' ? 'white' : 'black' }">
                    <v-icon :style="{ color: tab === 'solicitudes' ? 'white' : 'black' }">mdi-file-document-arrow-right</v-icon>
                    <span class="hidden-xs-only">SOLICITUDES</span>
                </v-btn>
                <v-btn value="procesamientos" :color="tab === 'procesamientos' ? 'warning' : ''" :style="{ color: tab === 'procesamientos' ? 'white' : 'black' }">
                    <v-icon :style="{ color: tab === 'procesamientos' ? 'white' : 'black' }">mdi-tools</v-icon>
                    <span class="hidden-xs-only">PROCESAMIENTOS</span>
                </v-btn>
                <v-btn value="resultados" :color="tab === 'resultados' ? 'success' : ''" :style="{ color: tab === 'resultados' ? 'white' : 'black' }">
                    <v-icon :style="{ color: tab === 'resultados' ? 'white' : 'black' }">mdi-file-sign</v-icon>
                    <span class="hidden-xs-only">RESULTADOS</span>
                </v-btn>

            </v-btn-toggle>

        </div>
        <div class="mt-3">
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
        </div>
    </v-card>
</template>

<script>
import Solicitudes from '../../components/Solicitudes/Index.vue'
import Procesamientos from '../../components/Procesamientos/Index.vue'
import Resultados from '../../components/Resultados/Index.vue'

import {mapState} from 'vuex'

export default {
    components: {
        Solicitudes,
        Procesamientos,
        Resultados,
    },

    data() {
        return {
            tab: 'solicitudes',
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

}
</script>

<style>

</style>
