<template>
    <div>
        crud de notas de enfermeria
    </div>
</template>

<script>
import SingosVitales from '../../components/SignoVital/Index.vue'
import {mapState} from 'vuex'

export default {
    components: {
        SingosVitales,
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
