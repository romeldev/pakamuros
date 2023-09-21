<template>
    <div>
        <Consulta
            :atencion="atencion"
            :consulta="consulta"
            :diagnosticos="diagnosticos"
            :procedimientos="procedimientos"
            :readonly="readMode"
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
            procedimientos: (state) => state.externa.atencion.procedimientos,
        }),

        readMode() {
            return this.atencion.IdMedicoIngreso != this.$user().IdMedico
                && !this.$canItem('AtencionCE', 'Modificar')
        },
    },
}
</script>
