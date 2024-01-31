<template>
    <v-row>
        <!-- Interconsultas -->
        <v-col cols="12" sm="6">
            <Interconsultas
                :readonly="readonly"
                :IdAtencion="atencion.IdAtencion"
                :IdPaciente="atencion.IdPaciente"
                :IdServicio="atencion.IdServicioIngreso"
                :IdMedicoSolicitante="atencion.IdMedicoIngreso"
                :IdEspecialidadSolicitante="atencion.IdEspecialidadIngreso"
                :IdTipoServicio="1"
                :IdEvolucion="null"
                :items="interconsultas"
                :diagnosticos="diagnosticos"
            />
        </v-col>
        <!-- DestinoAtencion -->
        <v-col cols="12" sm="6">
            <DestinoAtencion
                :readonly="readonly"
                :Atencion="atencion"
                :Egreso="atencion.Egreso"
            />
        </v-col>
    </v-row>
</template>

<script>
import { mapState } from 'vuex'

import DestinoAtencion from '../../components/DestinoAtencion/Index.vue'
import Interconsultas from '@moduleCommon/components/Interconsulta2/Index.vue'

export default {
    components: {
        DestinoAtencion,
        Interconsultas,
    },

    data() {
        return {

        }
    },

    computed: {
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,
            diagnosticos: (state) => state.externa.atencion.diagnosticos,
            interconsultas: (state) => state.externa.atencion.interconsultas,

            recetasFarm: (state) => state.externa.atencion.recetasFarm,
            recetasServ: (state) => state.externa.atencion.recetasServ,
            solicitudesProcedimientos: (state) => state.externa.atencion.solicitudesProcedimientos,
            ordenesTerapias: (state) => state.externa.atencion.ordenesTerapias,
            atencionFechaExacta: (state) => state.system.config.AtencionCeFechaExacta=='1',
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
