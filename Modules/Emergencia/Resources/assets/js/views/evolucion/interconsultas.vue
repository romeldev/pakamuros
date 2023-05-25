<template>
    <div>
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
    </div>
</template>

<script>
import { mapState, mapGetters } from 'vuex'
import Interconsultas from '@moduleCommon/components/Interconsulta/Index.vue'

export default {
    components: {
        Interconsultas,
    },
    data() {
        return {
            loading: false,
            IdEvolucion: null,
        }
    },

    computed: {
        ...mapState({
            atencion: (state) => state.emergencia.atencion.atencion,
            evoluciones: (state) => state.emergencia.atencion.evoluciones,
        }),

        evolucion() {
            return this.evoluciones.find(x => x.IdEvolucion == this.IdEvolucion) || {}
        },

        diagnosticos() {
            return this.evolucion.Diagnosticos || []
        },

        interconsultas() {
            return this.evolucion.Interconsultas || []
        },

        ...mapGetters({
            evolucionActual: 'emergencia/atencion/GET_EVOLUCION_ACTUAL',
        }),

        esEvolucionActual(){
            const esMedicoDeEvolucion = this.evolucion.IdMedico == this.$user().IdMedico
            const esEvolucionActual = this.evolucion.IdEvolucion == this.evolucionActual.IdEvolucion
            return esEvolucionActual && esMedicoDeEvolucion
        },
    },

    watch: {
        '$route.params.IdEvolucion': {
            immediate: true,
            handler: function (val, oldVal) {
                this.IdEvolucion = val
            },
        }
    },
}
</script>

<style>

</style>
