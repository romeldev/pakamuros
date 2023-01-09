<template>
    <div>
        <Solicitudes
            :atencion="atencion"
            :estancia="estanciaActual"
            :diagnosticos="diagnosticos"
        />
    </div>
</template>

<script>

import { mapState, mapGetters } from 'vuex'

import Solicitudes from '../../components/SolicitudMedica/Index.vue'

export default {
    components: {
        Solicitudes,
    },

    data() {
        return {

        }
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
