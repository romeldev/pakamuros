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
                :IdClasificacionDx="1"            
            />
        </v-col>

        <!-- Otras Actividades para His -->
        <v-col cols="12">
            <OtrasActividades ref="OtrasActividades"
                :IdAtencion="atencion.IdAtencion"
                :IdPaciente="atencion.IdPaciente"
                :IdServicio="atencion.IdServicioIngreso"
                :IdMedico="atencion.IdMedicoIngreso"
                :items="OtrasActividades"
                :Diagnosticos="diagnosticos"
                :readMode="!ateCeEditable"
                :SubClasificacionesDx="SubClasificacionesDx"
            />
        </v-col>
        
    </v-row>
</template>

<script>

import { mapState } from 'vuex'
import Procedimientos from '../../components/Procedimiento/Index.vue'
import OtrasActividades from '@moduleHis/views/OtrasActividades.vue'

export default {
    components: {
        Procedimientos,
        OtrasActividades
    },

    computed: {
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,           
            diagnosticos: (state) => state.externa.atencion.diagnosticos,
            procedimientos: (state) => state.externa.atencion.procedimientos,
            atencionFechaExacta: (state) => state.system.config.AtencionCeFechaExacta=='1',
            SubClasificacionesDx: state => state.repo.maestras.subclasificacionesDx, // agregado
            OtrasActividades: state => state.externa.atencion.otrasActividades, //agregado

            
        }),
    },
}
</script>

<style>

</style>
