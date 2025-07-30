<template>
    <div>
        <Insumos
            :IdAtencion="atencion.IdAtencion"
            :IdEmpleado="IdEmpleado"
            :SecuenciaEstancia="estanciaActual.Secuencia"
        />
    </div>
</template>

<script>

import Insumos from '../../components/GestionCama/Index.vue'
import { mapState, mapGetters } from 'vuex'

export default {
    components: {
        Insumos,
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
