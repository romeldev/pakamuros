<template>
    <div>
        <Interconsultas ref="Interconsultas" :IdAtencion="atencion.IdAtencion" />
    </div>
</template>

<script>

import { mapState } from 'vuex'
import Interconsultas from './../../components/Interconsulta/Index.vue'

export default {
    components: {
        Interconsultas,
    },

    mounted() {
        this.$refs.Interconsultas.getData()
    },

    computed: {
        ...mapState({
            atencion: (state) => state.emergencia.atencion.atencion,
        }),
    }
}
</script>

<style>

</style>
