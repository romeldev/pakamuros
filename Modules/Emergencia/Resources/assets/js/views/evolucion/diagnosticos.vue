<template>
    <div>
        <Diagnosticos ref="Diagnosticos"
            :IdEvolucion="evolucion.IdEvolucion"

            :items="diagnosticos"
            :loading="loading"
            :IdClasificacion="7"
            :readMode="!esEvolucionActual"
        />
    </div>
</template>

<script>
import { mapState, mapGetters } from 'vuex'
import Diagnosticos from './../../components/EvolucionDiagnostico/Index.vue'

export default {
    components: {
        Diagnosticos,
    },

    data() {
        return {
            loading: false,
            IdEvolucion: null,
        }
    },

    computed: {
        ...mapState({
            evoluciones: (state) => state.emergencia.atencion.evoluciones,
        }),

        evolucion() {
            return this.evoluciones.find(x => x.IdEvolucion == this.IdEvolucion) || {}
        },

        diagnosticos() {
            return this.evolucion.Diagnosticos || []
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
            handler: function (val) {
                this.IdEvolucion = val
            },
        }
    },
}
</script>

<style>

</style>
