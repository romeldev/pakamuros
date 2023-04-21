<template>
    <Diagnosticos ref="Diagnosticos"
        :IdEvolucion="evolucion.IdEvolucion"

        :items="diagnosticos"
        :loading="loading"

        :IdClasificacion="7"

        :readMode="!esEvolucionActual"
    />
</template>

<script>
import { mapState, mapGetters } from 'vuex'
import Diagnosticos from './../../components/EvolucionDiagnostico/Index.vue'

export default {
    components: {
        Diagnosticos,
    },

    computed: {
        ...mapState({
            evolucion: (state) => state.emergencia.evo.evolucion,
            diagnosticos: (state) => state.emergencia.evo.diagnosticos,
            dietas: (state) => state.emergencia.evo.dietas,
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
            await this.$store.dispatch('emergencia/evo/getDiagnosticos')
            this.loading = false
        }
    },
}
</script>

<style>

</style>
