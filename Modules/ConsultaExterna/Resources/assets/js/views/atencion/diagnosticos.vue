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
        }),

        readonly() {
            return !(this.atencion.IdMedicoIngreso === this.$user().IdMedico && this.$canItem('AtencionesCE', 'Modificar')===true)
        },
    },
}
</script>

<style>

</style>
