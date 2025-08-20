<template>
    <v-row>
        <v-col cols="12">
            <Procedimientos
                :readonly="!ateCeEditable"
                :IdAtencion="atencion.IdAtencion"
                :diagnosticos="diagnosticos"
                :IdTipoFinanciamiento="atencion.IdTipoFinanciamiento"
                :IdPuntoCarga="atencion.IdPuntoCargaSI"
                :items="procedimientos"
                :atencion="atencion"
                :IdServicioIngreso="atencion.IdServicioIngreso"
                :IdClasificacionDx="1"
                :HisProgramas="atencion.HisProgramas"            
            />
        </v-col>

    </v-row>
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
