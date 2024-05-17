<template>
    <div>
        <Consulta
            :atencion="atencion"
            :consulta="consulta"
            :diagnosticos="diagnosticos"
            :readonly="!ateCeEditable"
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
            atencion: (state) => state.externa.atencion.atencion,
            consulta: (state) => state.externa.atencion.consulta,
            diagnosticos: (state) => state.externa.atencion.diagnosticos,
        }),
    },
}
</script>
