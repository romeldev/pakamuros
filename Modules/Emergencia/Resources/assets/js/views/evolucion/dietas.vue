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
        }
    },

    mounted() {
        // this.getData()
    },

    watch: {
        '$route': {
            immediate: true,
            handler() {
                this.$nextTick(() => {
                    this.getData()
                })
            },
        }
    },

    computed: {
        ...mapState({
            evolucion: (state) => state.emergencia.evo.evolucion,
            dietas: (state) => state.emergencia.evo.dietas,
        }),

        ...mapGetters({
            evolucionActual: 'emergencia/atencion/GET_EVOLUCION_ACTUAL',
        }),

        esEvolucionActual(){
            return this.evolucion.IdEvolucion == this.evolucionActual.IdEvolucion
        },
    },

    methods: {
        async getData() {
            this.loading = true
            const dietas = await this.$store.dispatch('emergencia/evo/getDietas')
            this.loading = false
        }
    },
}
</script>

<style>

</style>
