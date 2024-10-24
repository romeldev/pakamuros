<template>
    <v-row class="ml-1 mr-1">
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
    </v-row>
</template>

<script>
import { mapState } from 'vuex'
import Recetas from '@moduleCE/components/Receta/Index.vue'
import ApoyoDx from '@moduleCE/components/ApoyoDx/Index.vue'
import SolicitudesProcedimientos from '@moduleCommon/components/SolicitudProcedimiento/Index.vue'
import OrdenTerapias from '@moduleReh/components/OrdenTerapia/Index.vue'

export default {
    components: {
        Recetas,
        ApoyoDx,
        SolicitudesProcedimientos,
        OrdenTerapias,
    },

    data() {
        return {

        }
    },

    computed: {
        ...mapState({
            atencion: (state) => state.archivo.atencion.atencion,
            diagnosticos: (state) => state.archivo.atencion.diagnosticos,
            recetasFarm: (state) => state. archivo.atencion.recetasFarm,
            recetasServ: (state) => state. archivo.atencion.recetasServ,
            solicitudesProcedimientos: (state) => state.archivo.atencion.solicitudesProcedimientos,
            ordenesTerapias: (state) => state. archivo.atencion.ordenesTerapias,
        }),

        readonly() {
            return this.atencion.IdMedicoIngreso != this.$user().IdMedico
                && !this.$canItem('AtencionCE', 'Modificar')
        },
    },
}
</script>

<style>

</style>
