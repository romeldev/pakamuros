<template>
    <div>
        <Solicitudes
            :atencion="atencion"
            :estancia="estanciaActual"
            :diagnosticos="diagnosticos"
            :IdEvolucion="IdEvolucion"
            :readMode="readMode"
        />
    </div>
</template>

<script>

import { mapState, mapGetters } from 'vuex'

import Solicitudes from '../../components/RecetaFarm/Index.vue'

export default {
    props: {
        IdEvolucion: { type: Number },
        readMode: { type: Boolean, default: false },
    },
    components: {
        Solicitudes,
    },

    async mounted() {
        await this.$store.dispatch('emergencia/atencion/getDiagnosticos')
    },

    computed: {
        ...mapState({
            atencion: (state) => state.emergencia.atencion.atencion,
            diagnosticos: (state) => state.emergencia.atencion.diagnosticos,
        }),

        ...mapGetters({
            estanciaActual: 'emergencia/atencion/GET_ESTANCIA_ACTUAL',
        }),
    }
}
</script>

<style>

</style>
