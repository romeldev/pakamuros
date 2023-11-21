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
                :IdPrograma="IdPrograma"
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
                :IdPrograma="IdPrograma"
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
import { mapState, mapGetters } from 'vuex'
import Recetas from '../../components/Receta/Index.vue'
import ApoyoDx from '../../components/ApoyoDx/Index.vue'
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
            atencion: (state) => state.externa.atencion.atencion,
            diagnosticos: (state) => state.externa.atencion.diagnosticos,
            recetasFarm: (state) => state.externa.atencion.recetasFarm,
            recetasServ: (state) => state.externa.atencion.recetasServ,
            solicitudesProcedimientos: (state) => state.externa.atencion.solicitudesProcedimientos,
            ordenesTerapias: (state) => state.externa.atencion.ordenesTerapias,
        }),

        ...mapGetters({
            IdPrograma: 'externa/atencion/IdPrograma',
        }),

        readonly() {
            return !(this.atencion.IdMedicoIngreso === this.$user().IdMedico && this.$canItem('AtencionCE', 'Modificar')===true)
        },
    },
}
</script>

<style>

</style>
