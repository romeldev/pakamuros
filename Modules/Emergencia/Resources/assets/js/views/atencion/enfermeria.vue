<template>
    <div>
        <Visitas :IdCuenta="atencion.IdCuenta" :IdAtencion="atencion.IdAtencion" />
    </div>
</template>

<script>

import { mapState } from 'vuex'
import Visitas from './../../components/Visita/Index.vue'

export default {
    components: {
        Visitas,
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
