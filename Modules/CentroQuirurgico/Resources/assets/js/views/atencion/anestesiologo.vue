<template>
    <ReporteAnestesiologo :programacion="programacion"  :atencion="atencion" />
</template>

<script>
import { mapState } from 'vuex';

import ReporteAnestesiologo from '../../components/ReporteAnestesiologo/Index.vue'
export default {
    components: {
        ReporteAnestesiologo
    },
    computed: {
        ...mapState({
          //  atencion: state => state.cqx.atencion.data,
            atencion: (state) => state.cqx.atencion.data,
            programacion: state => state.cqx.atencion.programacion,
        })
    }
  
}
</script>

<style>

</style>