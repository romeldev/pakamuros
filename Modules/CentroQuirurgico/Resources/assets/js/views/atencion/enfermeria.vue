<template>
    <ReporteEnfermeria  :IdAtencion="atencion.IdAtencion" 
        :atencion="atencion" :programacion="programacion"
      />
</template>

<script>
import ReporteEnfermeria from '../../components/ReporteEnfermeria/Index.vue'
import {mapState} from 'vuex'

export default {
    components: {
        ReporteEnfermeria
    },
    computed: {
        ...mapState({
            atencion: (state) => state.cqx.atencion.data,
            paciente: (state) => state.cqx.atencion.data.Paciente || {},
            emerHosp: (state) => state.cqx.atencion.data.EmerHosp,
            programacion: state => state.cqx.atencion.programacion,
           // reporteAnestesiologo: state => state.cqx.programacion.ReporteAnestesiologo,

        }),
       
       
    },
}
</script>

<style>

</style>