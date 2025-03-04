<template>

    <v-card flat>
  
        <v-card-text>
            <SingosVitales 
                :IdAtencion="atencion.IdAtencion"
                :atencion="atencion"
                @submited="submited"
            />

            
        </v-card-text>
    </v-card>
</template>

<script>
import SingosVitales from './../../components/SignoVital/Index.vue'

//import Egresos24 from './../../components/Egreso24/Index.vue'

import {mapState} from 'vuex'

export default {
    components: {
        SingosVitales,
       
    },

    data() {
        return {
           // tab: 'sv',
            estanciasX : [],
            
        }
    },

    mounted(){
        this.estanciasX = structuredClone(this.estancias)
        
    },

    computed: {
        ...mapState({
           // atencion: state => state.cqx.atencion.data,
            atencion: (state) => state.cqx.atencion.data,

            paciente: (state) => state.cqx.atencion.data.Paciente || {},
            emerHosp: (state) => state.cqx.atencion.data.EmerHosp,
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
            const path = `/cqx/grafica-sv?IdAtencion=${IdAtencion}&IdEstancia=${estancia?.IdEstancia ?? 0}`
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
