<template>
    <div>
        <Evoluciones
            :IdAtencion="atencion.IdAtencion"
            :IdEmpleado="IdEmpleado"
            :SecuenciaEstancia="estanciaActual.Secuencia"
        />
    </div>
</template>

<script>

import Evoluciones from './../../components/Evolucion/Index.vue'
import { mapState, mapGetters } from 'vuex'

export default {
    components: {
        Evoluciones,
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
