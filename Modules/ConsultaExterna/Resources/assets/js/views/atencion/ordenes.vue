<template>
    <v-row>
        <!-- Recetas -->
        <v-col cols="12" sm="12" md="5">
            <Recetas ref="Recetas"
                :readonly="readonly"
                :atencion="atencion"
                :diagnosticos="diagnosticos"
                :IdMedico="atencion.IdMedicoIngreso"
                :IdServicio="atencion.IdServicioIngreso"
                :items="recetasFarm"
                :IdFarmacia="8"
                :enablePrescriptor="enablePrescriptor"
            />
        </v-col>
        <!-- ApoyoDx -->
        <v-col cols="12" sm="12" md="7">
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
        <!--v-col cols="12"-->
            <!--v-card outlined>
                <v-card-subtitle class="warning--text py-2">
                    <v-icon color="warning" class="mr-2">mdi-alert</v-icon>
                    <b>SOLICITUDES DE OTROS PROCEDIMIENTOS (No se agregan al FUA de la atención actual)</b>
                </v-card-subtitle>
                <v-card-text class="warning--text pb-0">
                    Esta opción ya no se encuentra disponible. Usar la opcion de "SOLICITUDES - APOYO DX Y PROCEDIMIENTOS"
                </v-card-text>
            </v-card-->
            <!-- <SolicitudesProcedimientos ref="SolicitudesProcedimientos"
                :readonly="readonly"
                :IdCuenta="atencion.IdCuenta"
                :diagnosticos="diagnosticos"
                :IdTipoFinanciamiento="atencion.IdTipoFinanciamiento"
                :IdPuntoCarga="atencion.IdPuntoCargaSI"
                :items="solicitudesProcedimientos"
            /> -->
        <!--/v-col-->
        <!-- OrdenTerapias -->
        <v-col cols="12" sm="12" md="5" v-if="atencion.GeneraOrdenTerapia == 1">
            <OrdenTerapias ref="OrdenTerapias"
                :readonly="readonly"
                :IdAtencion="atencion.IdAtencion"
                :IdPaciente="atencion.IdPaciente"
                :IdServicio="atencion.IdServicioIngreso"
                :IdMedico="atencion.IdMedicoIngreso"
                :items="ordenesTerapias"
                :Diagnosticos="diagnosticos"
                :readMode="readonly"
                :IdTipoFinanciamiento="atencion.IdTipoFinanciamiento"
            />
        </v-col>
        <v-col cols="12" sm="12" :md="atencion.GeneraOrdenTerapia != 1 ? 12 : 7">
            <Solicitudes ref="Solicitudes"
                :readonly="readonly"
                :Atencion="atencion"
                :IdAtencion="atencion.IdAtencion"
                :IdPaciente="atencion.IdPaciente"
                :IdServicio="atencion.IdServicioIngreso"
                :IdMedico="atencion.IdMedicoIngreso"
                :Diagnosticos="diagnosticos"
                :readMode="readonly"
            />
        </v-col>
        <!-- Otras Actividades para His -->
        <v-col cols="12" v-if="diagnosticos.length === 0 && atencion.HisProgramas">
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
import Solicitudes from '@moduleAnatoPato/components/Solicitudes/Index.vue'

export default {
    components: {
        Recetas,
        ApoyoDx,
        SolicitudesProcedimientos,
        OrdenTerapias,
        OtrasActividades,
        Solicitudes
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
