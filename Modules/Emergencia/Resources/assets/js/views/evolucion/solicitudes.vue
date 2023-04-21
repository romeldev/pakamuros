<template>
    <Recetas ref="Recetas"
        :atencion="atencion"
        :diagnosticos="diagnosticos"
        :IdMedico="evolucion.IdMedico"
        :IdServicio="evolucion.IdServicio"

        :items="recetasServ"
        :loading="loading"

        :IdEvolucion="evolucion.IdEvolucion"

        :readMode="!esEvolucionActual"
    />
</template>

<script>
import { mapState, mapGetters } from 'vuex'
import Recetas from '@moduleCommon/components/RecetaServ/Index.vue'

export default {
    components: {
        Recetas,
    },

    computed: {
        ...mapState({
            atencion: (state) => state.emergencia.atencion.atencion,
            diagnosticos: (state) => state.emergencia.evo.diagnosticos,
            recetasServ: (state) => state.emergencia.evo.recetasServ,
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

    methods: {
        async getData() {
            this.loading = true
            await this.$store.dispatch('emergencia/evo/getRecetasServ')
            this.loading = false
        }
    },
}
</script>

<style>

</style>
