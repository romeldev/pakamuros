<template>
    <div>
        <Formateria
            :atencion="atencion"
            :odontoEvaluacion="odontoEvaluacion"
            :interconsultas="interconsultas"
            :recetasFarm="recetasFarm"
            :recetasServ="recetasServ"
            :solicitudesProcedimientos="solicitudesProcedimientos"
            :ordenesTerapias="ordenesTerapias"
        />
    </div>
</template>

<script>
import { mapState } from 'vuex'
import Formateria from '../../components/Formateria/Index.vue'

export default {
    components: {
        Formateria,
    },

    computed: {
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,
            interconsultas: (state) => state.externa.atencion.interconsultas,
            recetasFarm: (state) => state.externa.atencion.recetasFarm,
            recetasServ: (state) => state.externa.atencion.recetasServ,
            solicitudesProcedimientos: (state) => state.externa.atencion.solicitudesProcedimientos,
            ordenesTerapias: (state) => state.externa.atencion.ordenesTerapias,
            odontoEvaluacion: (state) => state.externa.atencion.odontoEvaluacion,
        }),
    }
}
</script>

<style>

</style>
