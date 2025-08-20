<template>
    <div>
        <Consulta
            :atencion="atencion"
            :consulta="consulta"
            :diagnosticos="diagnosticos"
            :readonly="!ateRehEditable"
        />
    </div>
</template>

<script>
import { mapState } from 'vuex'
import Consulta from '../../components/Consulta/Index.vue'

export default {
    components: {
        Consulta,
    },

    data() {
        return {

        }
    },

    computed: {
        ...mapState({
            atencion: (state) => state.rehabilitacion.atencion.atencion,
            consulta: (state) => state.rehabilitacion.atencion.consulta,
            diagnosticos: (state) => state.rehabilitacion.atencion.diagnosticos,
        }),
    },
}
</script>