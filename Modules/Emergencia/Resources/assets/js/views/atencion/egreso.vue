<template>
    <div>
        <AltaForm
            :atencion="atencion"
            :evolucionActual="evolucionActual"
            :estanciaActual="estanciaActual"
            :diagnosticos="diagnosticos"
            class="mx-auto"
        />
    </div>
</template>

<script>
import AltaForm from '@moduleEmer/components/Alta/AltaForm.vue'
import { mapState, mapGetters } from 'vuex'

export default {
    components: {
        AltaForm,
    },

    computed: {
        ...mapState({
            atencion: (state) => state.emergencia.atencion.atencion,
            evoluciones: (state) => state.emergencia.atencion.evoluciones,
            diagnosticos: (state) => state.emergencia.atencion.diagnosticos,
        }),

        ...mapGetters({
            evolucionActual: 'emergencia/atencion/GET_EVOLUCION_ACTUAL',
            estanciaActual: 'emergencia/atencion/GET_ESTANCIA_ACTUAL',
        }),

        // esEvolucionActual(){
        //     const esMedicoDeEvolucion = this.evolucion.IdMedico == this.$user().IdMedico
        //     const esEvolucionActual = this.evolucion.IdEvolucion == this.evolucionActual.IdEvolucion
        //     return esEvolucionActual && esMedicoDeEvolucion
        // },
    }
}
</script>

<style>

</style>
