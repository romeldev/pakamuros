<template>
    <v-row>
        <!-- Recetas -->
        <v-col cols="12" sm="12">
            <Recetas ref="Recetas"
                :readonly="readonly"
                :atencion="atencion"
                :IdAtencion="atencion.IdAtencion" 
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
//import Recetas from '../../components/Medicamentos/Index.vue'
//import Recetas from '../../../../../../ConsultaExterna/Resources/assets/js/components/Receta/Index.vue'
import Recetas from '@moduleCommon/components/RecetaFarm/Index.vue'



export default {
    components: {
        Recetas,
      
    },

    data() {
        return {

        }
    },

    computed: {
        ...mapState({
            atencion: state => state.cqx.atencion.data,
            recetasFarm: state => state. cqx.atencion.recetasFarm,


           // diagnosticos: (state) => state.cqx.atencion.diagnosticos,
           diagnosticos: state => state.cqx.atencion.diagnosticos,
            
          //  recetasFarm: (state) => state.externa.atencion.recetasFarm,
            recetasServ: (state) => state.externa.atencion.recetasServ,
            solicitudesProcedimientos: (state) => state.externa.atencion.solicitudesProcedimientos,
            ordenesTerapias: (state) => state.externa.atencion.ordenesTerapias,
            atencionFechaExacta: (state) => state.system.config.AtencionCeFechaExacta=='1',
            servicios: (state) => state.repo.maestras.servicios,
            SubClasificacionesDx: state => state.repo.maestras.subclasificacionesDx, // agregado
            OtrasActividades: state => state.externa.atencion.otrasActividades, //agregado
           
        }),

        readonly() {
            return !this.ateCeEditable
        },

        enablePrescriptor() {
            const servicio = this.servicios.find(x => x.IdServicio == this.atencion.IdServicioIngreso)
            return servicio?.GeneraFuaEnBuzon===true
        },
    },
}
</script>

<style>

</style>
