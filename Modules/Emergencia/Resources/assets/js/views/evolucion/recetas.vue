<template>
    <Recetas ref="Recetas"
        :atencion="atencion"
        :diagnosticos="diagnosticos"
        :IdMedico="evolucion.IdMedico"
        :IdServicio="evolucion.IdServicio"

        :items="recetasFarm"
        :loading="loading"

        :IdEvolucion="evolucion.IdEvolucion"

        :readMode="!esEvolucionActual"
        :IdFarmacia="_IdFarmacia"
    />
</template>

<script>
import { mapState, mapGetters } from 'vuex'
import Recetas from '@moduleCommon/components/RecetaFarm/Index.vue'

export default {
    components: {
        Recetas,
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
            servicios: (state) => state.repo.maestras.servicios,
        }),

        evolucion() {
            return this.evoluciones.find(x => x.IdEvolucion == this.IdEvolucion) || {}
        },

        diagnosticos() {
            return this.evolucion.Diagnosticos || []
        },

        recetasFarm() {
            return this.evolucion.RecetasFarm || []
        },

        ...mapGetters({
            evolucionActual: 'emergencia/atencion/GET_EVOLUCION_ACTUAL',
        }),

        esEvolucionActual(){
            const esMedicoDeEvolucion = this.evolucion.IdMedico == this.$user().IdMedico
            const esEvolucionActual = this.evolucion.IdEvolucion == this.evolucionActual.IdEvolucion
            return esEvolucionActual && esMedicoDeEvolucion
        },

        _IdFarmacia() {
            const evoServicio =  this.servicios.find(x => x.value == this.evolucion.IdServicio)
            if(evoServicio?.TipoEmergencia == 1) { // EMERGENCIA ADULTO
                return 211 //FARMACIA 6 - EMERGENCIA (NUEVA) - SISMED
            } else if(evoServicio?.TipoEmergencia == 2) { // EMERGENCIA MADRE NINO
                return 6 //FARMACIA 1 PRINCIPAL-SISMED
            }
        }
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
