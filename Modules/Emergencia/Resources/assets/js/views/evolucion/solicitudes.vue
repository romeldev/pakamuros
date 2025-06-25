<template>
    <v-row>
        <v-col cols="12" sm="12">
            <Recetas ref="Recetas"
            :atencion="atencion"
            :diagnosticos="diagnosticos"
            :IdMedico="evolucion.IdMedico"
            :IdServicio="evolucion.IdServicio"

            :items="recetasServ"
            :loading="loading"

            :IdEvolucion="evolucion.IdEvolucion"

            :readMode="!evoEmEditable"

            :evoluciones="evoluciones"
        />
        </v-col>
        <v-col cols="12" sm="12">
            <Solicitudes ref="Solicitudes"
                :IdAtencion="atencion.IdAtencion"
                :IdPaciente="atencion.IdPaciente"
                :IdServicio="atencion.IdServicioIngreso"
                :IdMedico="atencion.IdMedicoIngreso"
                :diagnosticos="diagnosticos"
                :Atencion="atencion"
                :Paciente="paciente"
                :readMode="!evoEmEditable"
                :IdEvolucion="evolucion.IdEvolucion"
                :evoluciones="evoluciones"
            />
        </v-col>
    </v-row>
</template>

<script>
import { mapState, mapGetters } from 'vuex'
import Recetas from '@moduleCommon/components/RecetaServ/Index.vue'
import Solicitudes from '@moduleAnatoPato/components/Solicitudes/Index.vue'

export default {
    components: {
        Recetas,
        Solicitudes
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
            paciente: (state) => state.emergencia.atencion.paciente,
            evoluciones: (state) => state.emergencia.atencion.evoluciones,
        }),

        evolucion() {
            return this.evoluciones.find(x => x.IdEvolucion == this.IdEvolucion) || {}
        },

        diagnosticos() {
            return this.evolucion.Diagnosticos || []
        },

        recetasServ() {
            return this.evolucion.RecetasServ || []
        },

        ...mapGetters({
            evolucionActual: 'emergencia/atencion/GET_EVOLUCION_ACTUAL',
        }),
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
