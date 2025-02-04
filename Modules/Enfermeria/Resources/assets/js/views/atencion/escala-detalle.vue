<template>
    <EscalaAtencionDetalle :IdAtencion="atencion.IdAtencion" :Atencion="atencion" />
</template>

<script>
import EscalaAtencionDetalle from './../../components/EscalaAtencionDetalle/Index.vue'
import {mapState} from 'vuex'

export default {
    components: {
        EscalaAtencionDetalle,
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
