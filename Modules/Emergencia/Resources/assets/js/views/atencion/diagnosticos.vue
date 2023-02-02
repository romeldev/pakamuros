<template>
    <div>
        <AtencionDiagnosticos ref="AtencionDiagnosticos"
            :IdAtencion="atencion.IdAtencion"
            :IdClasificacion="2"
        />
    </div>
</template>

<script>

import { mapState, mapGetters } from 'vuex'

import AtencionDiagnosticos from './../../components/AtencionDiagnostico/Index.vue'

export default {
    components: {
        AtencionDiagnosticos,
    },

    data() {
        return {

        }
    },

    async mounted() {
        // await this.$store.dispatch('emergencia/atencion/getDiagnosticos')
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
