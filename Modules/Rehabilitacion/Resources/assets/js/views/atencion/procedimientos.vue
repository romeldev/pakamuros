<template>
    <v-row>
        <v-col cols="12">
            <Procedimientos
                :readonly="!ateRehEditable"
                :IdAtencion="atencion.IdAtencion"
                :diagnosticos="diagnosticos"
                :IdTipoFinanciamiento="atencion.IdTipoFinanciamiento"
                :IdPuntoCarga="atencion.IdPuntoCargaSI"
                :items="procedimientos"
                :atencion="atencion"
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
            atencion: (state) => state.rehabilitacion.atencion.atencion,           
            diagnosticos: (state) => state.rehabilitacion.atencion.diagnosticos,
            procedimientos: (state) => state.rehabilitacion.atencion.procedimientos,
            atencionFechaExacta: (state) => state.system.config.AtencionCeFechaExacta=='1',
            
        }),
    },
}
</script>

<style>

</style>
