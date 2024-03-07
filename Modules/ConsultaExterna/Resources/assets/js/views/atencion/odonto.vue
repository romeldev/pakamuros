<template>
    <Evaluacion :atencion="atencion" :evaluacion="evaluacion" :readonly="readonly"/>
</template>

<script>
import { mapState } from 'vuex'
import Evaluacion from '../../components/Odonto/Evaluacion.vue'

export default {
    components: {
        Evaluacion
    },

    computed: {
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,
            evaluacion: (state) => state.externa.atencion.odontoEvaluacion,
        }),

        readonly() {
            const FechaAtencionValida = this.atencionFechaExacta ? (this.$moment().format('DD/MM/YYYY') == this.$moment(this.atencion.FechaHoraIngreso).format('DD/MM/YYYY')) : true
            return !(this.atencion.IdMedicoIngreso === this.$user().IdMedico && this.$canItem('AtencionesCE', 'Modificar') === true && FechaAtencionValida)
        },
    },
}
</script>
