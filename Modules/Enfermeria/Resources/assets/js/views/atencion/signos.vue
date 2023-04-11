<template>
    <SingosVitales :IdAtencion="atencion.IdAtencion" :Atencion="atencion" />
</template>

<script>
import SingosVitales from './../../components/SignoVital/Index.vue'
import {mapState} from 'vuex'

export default {
    components: {
        SingosVitales,
    },

    computed: {
        ...mapState({
            atencion: (state) => state.emergencia.atencion.atencion,

        }),
    },
}
</script>

<style>

</style>
