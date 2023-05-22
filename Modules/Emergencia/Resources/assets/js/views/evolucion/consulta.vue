<template>
<div>
    <!-- <pre>{{evolucionCero}}</pre> -->
    <EvolucionForm ref="EvolucionForm"
        :IdEvolucion="evolucion.IdEvolucion"
        :evoluciones="evoluciones"

        :esEvolucionCero="esEvolucionCero"
        :esEvolucionActual="esEvolucionActual"
        :readMode="!esEvolucionActual"
    />
</div>
</template>

<script>
import { mapState, mapGetters } from 'vuex'
import EvolucionForm from './../../components/Evolucion/EvolucionForm.vue'

export default {
    components: {
        EvolucionForm,
    },

    computed: {
        ...mapState({
            evoluciones: (state) => state.emergencia.atencion.evoluciones,
            evolucion: (state) => state.emergencia.evo.evolucion,
            diagnosticos: (state) => state.emergencia.evo.diagnosticos,
            dietas: (state) => state.emergencia.evo.dietas,
        }),
        ...mapGetters({
            evolucionCero: 'emergencia/atencion/GET_EVOLUCION_CERO',
            evolucionActual: 'emergencia/atencion/GET_EVOLUCION_ACTUAL',
        }),

        esEvolucionCero(){
            return this.evolucion.IdEvolucion == this.evolucionCero.IdEvolucion
        },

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
                    this.$refs.EvolucionForm.setData(this.evolucion)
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
            await this.$store.dispatch('emergencia/evo/getEvolucion')
            this.loading = false
        }
    },
}
</script>

<style>

</style>
