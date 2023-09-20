<template>
    <div>
        <Consulta
            :atencion="atencion"
            :diagnosticos="diagnosticos"
            :procedimientos="procedimientos"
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
            diagnosticos: (state) => state.externa.atencion.diagnosticos,
            procedimientos: (state) => state.externa.atencion.procedimientos,
        }),
    },
}
</script>
