<template>
    <div>
        <Procedimientos
            :readonly="readonly"
            :IdAtencion="atencion.IdAtencion"
            :diagnosticos="diagnosticos"
            :IdTipoFinanciamiento="atencion.IdTipoFinanciamiento"
            :IdPuntoCarga="atencion.IdPuntoCargaSI"
            :items="procedimientos"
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
        }),

        readonly() {
            return !(this.atencion.IdMedicoIngreso === this.$user().IdMedico && this.$canItem('AtencionesCE', 'Modificar')===true)
        },
    },
}
</script>

<style>

</style>
