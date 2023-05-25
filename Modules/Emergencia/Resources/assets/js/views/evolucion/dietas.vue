<template>
    <Dietas ref="Dietas"
        :IdEvolucion="evolucion.IdEvolucion"
        :items="dietas"
        :loading="loading"
        :readMode="!esEvolucionActual"
    />
</template>

<script>
import { mapState, mapGetters } from 'vuex'
import Dietas from './../../components/EvolucionDieta/Index.vue'

export default {
    components: {
        Dietas,
    },

    data() {
        return {
            loading: false,
            IdEvolucion: null,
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

    computed: {
        ...mapState({
            evoluciones: (state) => state.emergencia.atencion.evoluciones,
        }),

        evolucion() {
            return this.evoluciones.find(x => x.IdEvolucion == this.IdEvolucion) || {}
        },

        dietas() {
            return this.evolucion.Dietas || []
        },

        ...mapGetters({
            evolucionActual: 'emergencia/atencion/GET_EVOLUCION_ACTUAL',
        }),

        esEvolucionActual(){
            return this.evolucion.IdEvolucion == this.evolucionActual.IdEvolucion
        },
    },
}
</script>

<style>

</style>
