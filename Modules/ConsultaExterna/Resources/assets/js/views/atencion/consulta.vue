<template>
    <div>
        {{ atencion.FechaIngreso }}

        <Consulta
            :atencion="atencion"
            :consulta="consulta"
            :diagnosticos="diagnosticos"
            :readonly="readonly"
        />

    </div>
</template>

<script>
import { mapState } from 'vuex'
import Consulta from '../../components/Consulta/Index.vue'

export default {
    components: {
        Consulta,
    },

    data() {
        return {

        }
    },

    mounted() {
        // console.log({
        //     'IdMedicoSession': this.$user().IdMedico,
        //     'IdMedicoIngreso': this.atencion.IdMedicoIngreso,
        //     'Permiso AtencionCE': this.$canItem('AtencionCE', 'Modificar'),
        // })
    },

    computed: {
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,
            consulta: (state) => state.externa.atencion.consulta,
            diagnosticos: (state) => state.externa.atencion.diagnosticos,
            atencionFechaExacta: (state) => state.system.config.AtencionCeFechaExacta=='1',
        }),

        readonly() {
            return false
            const FechaAtencionValida =  this.atencionFechaExacta? (this.$moment().format('DD/MM/YYYY') == this.$moment(this.atencion.FechaHoraIngreso).format('DD/MM/YYYY')) : true
            return !(this.atencion.IdMedicoIngreso === this.$user().IdMedico && this.$canItem('AtencionesCE', 'Modificar')===true && FechaAtencionValida)
        },
    },
}
</script>
