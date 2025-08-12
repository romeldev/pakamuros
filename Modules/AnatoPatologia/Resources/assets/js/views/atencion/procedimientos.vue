<template>
    <v-row>
        <v-col cols="12">
            <Procedimientos
                :readonly="!ateCeEditable"
                :IdAtencion="Atencion.IdAtencion"
                :diagnosticos="diagnosticos"
                :IdTipoFinanciamiento="atencion.IdTipoFinanciamiento"
                :IdPuntoCarga="atencion.IdPuntoCargaSI"
                
                :atencion="Atencion"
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
    props: {
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
    },
    components: {
        Procedimientos,
    },

    computed: {
        ...mapState({
            atencion: (state) => state.anatopatologia.atencion.atencion,           
            diagnosticos: (state) => state.anatopatologia.atencion.diagnosticos,
            procedimientos: (state) => state.anatopatologia.atencion.procedimientos,
            atencionFechaExacta: (state) => state.system.config.AtencionCeFechaExacta=='1',
            
        }),
    },
}
</script>

<style>

</style>
