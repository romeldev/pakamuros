<template>

    <v-card flat>
        <div class="text-center">
            <v-btn-toggle
                borderless
                v-model="tab"
            >
                <v-btn value="ecocardiograma" :color="tab === 'ecocardiograma' ? 'primary' : ''" :style="{ color: tab === 'ecocardiograma' ? 'white' : 'black' }">
                    <v-icon :style="{ color: tab === 'ecocardiograma' ? 'white' : 'black' }">mdi-file-document-arrow-right</v-icon>
                    <span class="hidden-xs-only">ECOCARDIOGRAMA</span>
                </v-btn>
            </v-btn-toggle>

        </div>
        <div class="mt-3">
            <Ecocardiograma v-show="tab === 'ecocardiograma'"
                :IdAtencion="atencion.IdAtencion"
                :Atencion="atencion"
            />
        </div>
    </v-card>
</template>

<script>
import Ecocardiograma from '../../components/Ecocardiograma/Index.vue'

import {mapState} from 'vuex'

export default {
    components: {
        Ecocardiograma,
    },

    data() {
        return {
            tab: 'ecocardiograma',
            estanciasX : [],
        }
    },

    mounted(){
        this.estanciasX = structuredClone(this.estancias)
    },

    computed: {
        ...mapState({
            atencion: (state) => state.topico.atencion.atencion,
            estancia: (state) => state.topico.atencion.atencion?.EstanciaActual || {},
            estancias: (state) => state.topico.atencion.atencion.Estancias,
            emerHosp: (state) => state.topico.atencion.atencion.EmerHosp,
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
