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
                this.setDataForm()
            },
        }
    },

    methods: {
        setDataForm() {
            this.$nextTick(() => {
                this.$refs.Prescripcion.setData(
                    this.evolucion.IdEvolucion,
                    JSON.parse(JSON.stringify(this.evolucion.Prescripcion))
                )
            })
        }
    }
}
</script>

<style>

</style>
