<template>
    <div>
        <Procedimientos
            :readonly="readonly"
            :IdAtencion="atencion.IdAtencion"
            :diagnosticos="diagnosticos"
            :IdTipoFinanciamiento="atencion.IdTipoFinanciamiento"
            :IdPuntoCarga="atencion.IdPuntoCargaSI"
            :items="procedimientos"
            :atencion="atencion"            
        />
    </div>
</template>

<script>

import { mapState } from 'vuex'
import Procedimientos from '../../components/Procedimiento/Index.vue'

export default {
    components: {
        Procedimientos,
    },

    computed: {
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,           
            diagnosticos: (state) => state.externa.atencion.diagnosticos,
            procedimientos: (state) => state.externa.atencion.procedimientos,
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
