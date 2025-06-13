<template>
    <div>
        <NotaaEnfermeria 
        :IdAtencion="atencion.IdAtencion" 
        :atencion="atencion"
        @submited="submited"
        :programacion="programacion" 
        />
    </div>
</template>

<script>
import NotaaEnfermeria from '../../components/NotaEnfermeria/Index.vue'
import {mapState} from 'vuex'

export default {
    components: {
        NotaaEnfermeria,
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
            atencion: (state) => state.cqx.atencion.data,
            paciente: (state) => state.cqx.atencion.data.Paciente || {},
            emerHosp: (state) => state.cqx.atencion.data.EmerHosp,
            programacion: state => state.cqx.atencion.programacion,
           // reporteAnestesiologo: state => state.cqx.programacion.ReporteAnestesiologo,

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
