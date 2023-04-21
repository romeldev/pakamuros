<template>
    <Prescripcion ref="Prescripcion"
        :IdEvolucion="evolucion.IdEvolucion"
        :evoluciones="evoluciones"
        :readMode="!esEvolucionActual"
    />
</template>

<script>
import { mapState, mapGetters } from 'vuex'
import Prescripcion from './../../components/Prescripcion/Index.vue'

export default {
    components: {
        Prescripcion,
    },

    computed: {
        ...mapState({
            evoluciones: (state) => state.emergencia.atencion.evoluciones,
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

    watch: {
        '$route': {
            immediate: true,
            handler() {
                this.$nextTick(() => {
                    this.$refs.Prescripcion.setData(this.evolucion)
                })
            },
        }
    },

    mounted() {
        // this.getData()
    },

    methods: {
        async getData() {
            this.loading = true
            await this.$store.dispatch('emergencia/evo/getPrescripcion')
            this.loading = false
        }
    },
}
</script>

<style>

</style>
