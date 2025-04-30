<template>
    <!-- <ReporteEnfermeria  :IdAtencion="atencion.IdAtencion" 
        :atencion="atencion" :programacion="programacion"
      /> -->
      <ReporteEnfermeria  :programacion="programacion" :atencion="atencion"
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

            programacion: state => state.cqx.atencion.programacion,
        })
    }
}
</script>

<style>

</style>