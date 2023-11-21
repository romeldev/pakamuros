<template>
    <div>
        <Diagnosticos
            :readonly="readonly"
            :IdAtencion="atencion.IdAtencion"
            :IdClasificacionDx="1"
            :items="diagnosticos"
            :IdPrograma="IdPrograma"
        />
    </div>
</template>

<script>

import { mapState, mapGetters } from 'vuex'
import Diagnosticos from '../../components/Diagnostico2/Index.vue'

export default {
    components: {
        Diagnosticos,
    },

    computed: {
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,
            diagnosticos: (state) => state.externa.atencion.diagnosticos,
            diagnosticos: (state) => state.externa.atencion.diagnosticos,
        }),

        ...mapGetters({
            IdPrograma: 'externa/atencion/IdPrograma',
        }),

        readonly() {
            return !(this.atencion.IdMedicoIngreso === this.$user().IdMedico && this.$canItem('AtencionCE', 'Modificar')===true)
        },
    },
}
</script>

<style>

</style>
