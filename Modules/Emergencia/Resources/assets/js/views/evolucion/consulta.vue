<template>
<div>
    <EvolucionForm ref="EvolucionForm"
        :IdEvolucion="evolucion.IdEvolucion"
        :evoluciones="evoluciones"
        :evolucion="evolucion"
        :esEvolucionCero="esEvolucionCero"
        :esEvolucionActual="esEvolucionActual"
        :readMode="!esEvolucionActual"
        :evolucionCero="evolucionCero"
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
            evolucionCero: 'emergencia/atencion/GET_EVOLUCION_CERO',
            evolucionActual: 'emergencia/atencion/GET_EVOLUCION_ACTUAL',
        }),

        esEvolucionCero(){
            return this.evolucion.IdEvolucion == this.evolucionCero.IdEvolucion
        },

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
                this.$refs.EvolucionForm.setData(
                    JSON.parse(JSON.stringify(this.evolucion))
                )
            })
        }
    }
}
</script>

<style>

</style>
