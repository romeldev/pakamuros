<template>
    <v-row>
        <!-- Recetas -->
        <v-col cols="12" sm="6">
            <Recetas ref="Recetas"
                :readonly="readonly"
                :atencion="atencion"
                :diagnosticos="diagnosticos"
                :IdMedico="atencion.IdMedicoIngreso"
                :IdServicio="atencion.IdServicioIngreso"
                :items="recetasFarm"
                :IdFarmacia="8"
            />
        </v-col>
        <!-- ApoyoDx -->
        <v-col cols="12" sm="6">
            <ApoyoDx ref="ApoyoDx"
                :readonly="readonly"
                :atencion="atencion"
                :diagnosticos="diagnosticos"
                :IdMedico="atencion.IdMedicoIngreso"
                :IdServicio="atencion.IdServicioIngreso"
                :items="recetasServ"
            />
        </v-col>
        <!-- SolicitudesProcedimientos -->
        <v-col cols="12">
            <SolicitudesProcedimientos ref="SolicitudesProcedimientos"
                :readonly="readonly"
                :IdCuenta="atencion.IdCuenta"
                :diagnosticos="diagnosticos"
                :IdTipoFinanciamiento="atencion.IdTipoFinanciamiento"
                :IdPuntoCarga="atencion.IdPuntoCargaSI"
                :items="solicitudesProcedimientos"
            />
        </v-col>
        <!-- OrdenTerapias -->
        <v-col cols="12">
            <OrdenTerapias ref="OrdenTerapias"
                :readonly="readonly"
                :IdAtencion="atencion.IdAtencion"
                :IdPaciente="atencion.IdPaciente"
                :IdServicio="atencion.IdServicioIngreso"
                :IdMedico="atencion.IdMedicoIngreso"
                :items="ordenesTerapias"
                :Diagnosticos="diagnosticos"
                :readMode="readonly"
            />
        </v-col>
        <!-- Otras Actividades para His -->
        <v-col cols="12">
            <OtrasActividades ref="OtrasActividades"
                :readonly="readonly"
                :IdAtencion="atencion.IdAtencion"
                :IdPaciente="atencion.IdPaciente"
                :IdServicio="atencion.IdServicioIngreso"
                :IdMedico="atencion.IdMedicoIngreso"
                :items="OtrasActividades"
                :Diagnosticos="diagnosticos"
                :readMode="readonly"
                :SubClasificacionesDx="SubClasificacionesDx"
            />
        </v-col>
    </v-row>
</template>

<script>
import { mapState } from 'vuex'
import Recetas from '../../components/Receta/Index.vue'
import ApoyoDx from '../../components/ApoyoDx/Index.vue'
import SolicitudesProcedimientos from '@moduleCommon/components/SolicitudProcedimiento/Index.vue'
import OrdenTerapias from '@moduleReh/components/OrdenTerapia/Index.vue'
import OtrasActividades from '@moduleHis/views/OtrasActividades.vue'

export default {
    components: {
        Recetas,
        ApoyoDx,
        SolicitudesProcedimientos,
        OrdenTerapias,
        OtrasActividades
    },

    data() {
        return {

        }
    },

    computed: {
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,
            diagnosticos: (state) => state.externa.atencion.diagnosticos,
            recetasFarm: (state) => state.externa.atencion.recetasFarm,
            recetasServ: (state) => state.externa.atencion.recetasServ,
            solicitudesProcedimientos: (state) => state.externa.atencion.solicitudesProcedimientos,
            ordenesTerapias: (state) => state.externa.atencion.ordenesTerapias,
            atencionFechaExacta: (state) => state.system.config.AtencionCeFechaExacta=='1',
            SubClasificacionesDx: state => state.repo.maestras.subclasificacionesDx,
            OtrasActividades: state => state.externa.atencion.otrasActividades, //agregado

        }),

        readonly() {
            const FechaAtencionValida =  this.atencionFechaExacta? (this.$moment().format('DD/MM/YYYY') == this.$moment(this.atencion.FechaHoraIngreso).format('DD/MM/YYYY')) : true
            return !(this.atencion.IdMedicoIngreso === this.$user().IdMedico && this.$canItem('AtencionesCE', 'Modificar')===true && FechaAtencionValida)
        },
    },
}
</script>

<style>

</style>
