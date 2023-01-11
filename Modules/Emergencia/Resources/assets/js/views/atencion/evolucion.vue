<template>
    <div>
        <VisitasMedicas ref="VisitasMedicas"
            :atencion="atencion"
            :estancia="estanciaActual"
        />
    </div>
</template>

<script>
import { mapState, mapGetters } from 'vuex'
import VisitasMedicas from './../../components/VisitaMedica/Index.vue'

export default {
    components: {
        VisitasMedicas,
    },

    computed: {
        ...mapState({
            atencion: (state) => state.emergencia.atencion.atencion,
        }),

        ...mapGetters({
            estanciaActual: 'emergencia/atencion/GET_ESTANCIA_ACTUAL'
        })
    },
}
</script>

<style>

</style>
