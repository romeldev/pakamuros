<template>

    <div class="mb-3">
        <Indicacion
            :IdEvolucion="evolucion.IdEvolucion"
            :items="indicaciones"
        />

        <br> <br>

        <Prescripcion ref="Prescripcion"
            :IdEvolucion="evolucion.IdEvolucion"
            :evoluciones="evoluciones"
            :readonly="!evoEmEditable"
        />
    </div>
</template>

<script>
import { mapState, mapGetters } from 'vuex'
import Prescripcion from './../../components/Prescripcion/Index.vue'
import Indicacion from './../../components/Indicacion/Index.vue'

export default {
    components: {
        Prescripcion,
        Indicacion,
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

        indicaciones() {
            return this.evolucion.Indicaciones || []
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
