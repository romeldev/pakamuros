<template>
    <div>
        <Solicitudes
            :atencion="atencion"
            :estancia="estanciaActual"
            :diagnosticos="evolucionDiagnosticos"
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
            diagnosticos: (state) => state.emergencia.evolucion.diagnosticos,
        }),

        evolucionDiagnosticos() {
            return this.diagnosticos.filter(diagnostico => diagnostico.IdEvolucion == this.IdEvolucion)
        },

        ...mapGetters({
            estanciaActual: 'emergencia/atencion/GET_ESTANCIA_ACTUAL',
        }),
    }
}
</script>

<style>

</style>
