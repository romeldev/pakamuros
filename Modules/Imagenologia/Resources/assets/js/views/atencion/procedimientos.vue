<template>
    <v-row>
        <v-col cols="12" sm="12" md="7">
            <Procedimientos
                :readonly="!ateImgEditable"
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
        <v-col cols="12" sm="12" md="5">
            <Recetas ref="Recetas"
                :readonly="!ateImgEditable"
                :atencion="atencion"
                :diagnosticos="diagnosticos"
                :IdMedico="atencion.IdMedicoIngreso"
                :IdServicio="atencion.IdServicioIngreso"
                :items="recetasFarm"
                :IdFarmacia="8"
                :enablePrescriptor="enablePrescriptor"
            />
        </v-col>

    </v-row>
</template>

<script>

import { mapState } from 'vuex'
//import Procedimientos from '../../components/Procedimiento/Index.vue'
import Procedimientos from '@moduleCE/components/Procedimiento/Index.vue'
import Recetas from '@moduleCE/components/Receta/Index.vue'

export default {
    components: {
        Procedimientos,
        Recetas
    },

    computed: {
        ...mapState({
            atencion: (state) => state.imagenologia.atencion.atencion,           
            diagnosticos: (state) => state.imagenologia.atencion.diagnosticos,
            procedimientos: (state) => state.imagenologia.atencion.procedimientos,
            atencionFechaExacta: (state) => state.system.config.AtencionCeFechaExacta=='1',
            servicios: (state) => state.repo.maestras.servicios,
            recetasFarm: (state) => state.imagenologia.atencion.recetasFarm,
            
        }),

        enablePrescriptor() {
            const servicio = this.servicios.find(x => x.IdServicio == this.atencion.IdServicioIngreso)
            return servicio?.GeneraFuaEnBuzon===true
        },
    },
}
</script>

<style>

</style>
