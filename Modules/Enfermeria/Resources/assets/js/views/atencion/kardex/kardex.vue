<template>
    <div>
        <Kardex
            :IdAtencion="atencion.IdAtencion"
            :IdEmpleado="IdEmpleado"
            :IdServicio="estanciaActual.IdServicio"
            :Secuencia="estanciaActual.Secuencia"
        />
    </div>
</template>

<script>
import Kardex from '@moduleEnfermeria/components/Kardex/Index.vue'
import { mapState, mapGetters } from 'vuex'

export default {
    components: {
        Kardex,
    },

    computed: {
        ...mapState({
            atencion: (state) => state.enfermeria.atencion.atencion,
        }),
        ...mapGetters({
            estanciaActual: 'enfermeria/atencion/GET_ESTANCIA_ACTUAL',
        }),

        IdEmpleado() {
            return this.$store.getters['GET_USER_ID']
        }
    },
}
</script>

<style>

</style>
