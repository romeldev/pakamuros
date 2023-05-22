<template>
    <Interconsultas ref="Interconsultas"
        :IdAtencion="atencion.IdAtencion"
        :IdPaciente="atencion.IdPaciente"
        :IdServicio="evolucion.IdServicio"
        :IdMedicoSolicitante="evolucion.IdMedico"
        :IdEspecialidadSolicitante="evolucion.IdEspecialidad"
        :Diagnosticos="diagnosticos"

        :items="interconsultas"
        :loading="loading"

        :IdTipoServicio="4"
        :IdEvolucion="evolucion.IdEvolucion"

        :readMode="!esEvolucionActual"
    />
</template>

<script>
import { mapState, mapGetters } from 'vuex'
import Interconsultas from '@moduleCommon/components/Interconsulta/Index.vue'

export default {
    components: {
        Interconsultas,
    },

    computed: {
        ...mapState({
            atencion: (state) => state.emergencia.atencion.atencion,
            diagnosticos: (state) => state.emergencia.evo.diagnosticos,
            interconsultas: (state) => state.emergencia.evo.interconsultas,
            evolucion: (state) => state.emergencia.evo.evolucion,
        }),

        ...mapGetters({
            evolucionActual: 'emergencia/atencion/GET_EVOLUCION_ACTUAL',
        }),

        esEvolucionActual(){
            return this.evolucion.IdEvolucion == this.evolucionActual.IdEvolucion
        },
    },

    data() {
        return {
            loading: false,
        }
    },


    mounted() {
        this.getData()
    },

    methods: {
        async getData() {
            this.loading = true
            await this.$store.dispatch('emergencia/evo/getInterconsultas')
            this.loading = false
        }
    },
}
</script>

<style>

</style>
