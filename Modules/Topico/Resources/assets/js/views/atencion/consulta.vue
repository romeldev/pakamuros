<template>
    <div>
        <Consulta
            :atencion="atencion"
            :consulta="consulta"
            :diagnosticos="diagnosticos"
            :readonly="!ateTopicoEditable"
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
            atencion: (state) => state.topico.atencion.atencion,
            consulta: (state) => state.topico.atencion.consulta,
            diagnosticos: (state) => state.topico.atencion.diagnosticos,
        }),
    },
}
</script>