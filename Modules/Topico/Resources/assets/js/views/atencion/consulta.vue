<template>
    <div>
        <Consulta
            :atencion="atencion"
            :readonly="!ateCeEditable"
            :IdAtencion="atencion.IdAtencion"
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
        }),
    },
}
</script>
