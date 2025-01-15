<template>
    <v-row>
        <!-- Interconsultas -->
        <v-col cols="12" sm="6">
            <Interconsultas
                :readonly="!this.ateCeEditable"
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
                :readonly="!this.ateCeEditable"
                :Atencion="atencion"
                :Egreso="atencion.Egreso"
            />

            <!-- <BtnContrareferencia
                class="mt-3"
                :IdCuenta="atencion.IdCuenta"
                :Contrareferencia="contrareferencia"
            /> -->
        </v-col>
    </v-row>
</template>

<script>
import { mapState } from 'vuex'

import DestinoAtencion from '../../components/DestinoAtencion/Index.vue'
import Interconsultas from '@moduleCommon/components/Interconsulta2/Index.vue'
import BtnContrareferencia from '../../components/Egreso/BtnContrareferencia.vue'

export default {
    components: {
        DestinoAtencion,
        Interconsultas,
        BtnContrareferencia,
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
            contrareferencia: (state) => state.externa.atencion.contrareferencia,

            recetasFarm: (state) => state.externa.atencion.recetasFarm,
            recetasServ: (state) => state.externa.atencion.recetasServ,
            solicitudesProcedimientos: (state) => state.externa.atencion.solicitudesProcedimientos,
            ordenesTerapias: (state) => state.externa.atencion.ordenesTerapias,
        }),
    },
}
</script>

<style>

</style>
