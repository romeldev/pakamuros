<template>
    <div>
        <Diagnosticos
            :readonly="readonly"
            :IdAtencion="atencion.IdAtencion"
            :IdClasificacionDx="1"
            :items="diagnosticos"
            :IdFuenteFinanciamiento="atencion.IdFuenteFinanciamiento"
        />
    </div>
</template>

<script>

import { mapState } from 'vuex'
import Diagnosticos from '../../components/Diagnostico2/Index.vue'

export default {
    components: {
        Diagnosticos,
    },

    computed: {
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,
            diagnosticos: (state) => state.externa.atencion.diagnosticos,
            atencionFechaExacta: (state) => state.system.config.AtencionCeFechaExacta=='1',
        }),

        readonly() {
            const FechaAtencionValida =  this.atencionFechaExacta? (this.$moment().format('DD/MM/YYYY') == this.$moment(this.atencion.FechaHoraIngreso).format('DD/MM/YYYY')) : true
            return !(this.atencion.IdMedicoIngreso === this.$user().IdMedico && this.$canItem('AtencionesCE', 'Modificar')===true && FechaAtencionValida)
        },
    },
}
</script>

<style>

</style>
