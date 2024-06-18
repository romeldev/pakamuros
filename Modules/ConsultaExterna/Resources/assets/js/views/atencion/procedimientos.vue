<template>
    <div>
        <Procedimientos
            :readonly="!ateCeEditable"
            :IdAtencion="atencion.IdAtencion"
            :diagnosticos="diagnosticos"
            :IdTipoFinanciamiento="atencion.IdTipoFinanciamiento"
            :IdPuntoCarga="atencion.IdPuntoCargaSI"
            :items="procedimientos"
            :atencion="atencion"
            :IdClasificacionDx="1"            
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
    },
}
</script>

<style>

</style>
