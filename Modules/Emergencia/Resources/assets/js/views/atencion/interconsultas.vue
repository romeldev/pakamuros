<template>
    <div>
        <Interconsultas ref="Interconsultas"
            :IdTipoServicio="IdTipoServicio"
            :IdAtencion="atencion.IdAtencion"
            :IdServicioS="estanciaActual.IdServicio"
            :IdPaciente="atencion.IdPaciente"
        />
    </div>
</template>

<script>

import { mapState, mapGetters } from 'vuex'

import Interconsultas from './../../components/Interconsulta/Index.vue'

export default {
    components: {
        Interconsultas,
    },

    data() {
        return {
            IdTipoServicio: 2, // Consultorios de Emergencia
        }
    },

    mounted() {
        this.$refs.Interconsultas.getData()
    },

    computed: {
        ...mapState({
            atencion: (state) => state.emergencia.atencion.atencion,
        }),

        ...mapGetters({
            estanciaActual: 'emergencia/atencion/GET_ESTANCIA_ACTUAL',
        }),
    }
}
</script>

<style>

</style>
