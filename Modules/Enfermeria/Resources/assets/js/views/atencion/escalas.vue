<template>
    <Escalas :IdAtencion="atencion.IdAtencion" :Atencion="atencion" />
</template>

<script>
import Escalas from './../../components/Escalas/Index.vue'
import {mapState} from 'vuex'

export default {
    components: {
        Escalas,
    },

    computed: {
        ...mapState({
            atencion: (state) => state.enfermeria.atencion.atencion,
        }),
    },
}
</script>

<style>

</style>
