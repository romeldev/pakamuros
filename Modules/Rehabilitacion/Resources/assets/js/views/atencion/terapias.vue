<template>
    <div>
        <v-row>
            <v-col cols="12" sm="12" md="12">
                <Terapias
                    :readonly="!ateRehEditable"
                    :IdAtencion="atencion.IdAtencion"
                    :IdClasificacionDx="1"
                    :IdPaciente="paciente.IdPaciente"
                    :IdCuentaAsociada="atencion.IdCuentaAsociada"
                    :SesionActual="atencion.SesionActual"
                    :IdOrdenAsociada="atencion.IdOrdenTerapia"
                    :IdFuenteFinanciamiento="atencion.IdFuenteFinanciamiento"
                    :OtrasActividades="OtrasActividades"
                    :HisProgramas="atencion.HisProgramas"
                />
            </v-col>
        </v-row>
    </div>
</template>

<script>

import { mapState } from 'vuex'
import Terapias from '../../components/OrdenTerapia/ordenes-terapias.vue'

export default {
    components: {
        Terapias,
    },

    computed: {
        ...mapState({
            atencion: (state) => state.rehabilitacion.atencion.atencion,
            paciente: (state) => state.rehabilitacion.atencion.atencion.Paciente,
            diagnosticos: (state) => state.rehabilitacion.atencion.diagnosticos,
            OtrasActividades: state => state.rehabilitacion.atencion.otrasActividades, //agregado
        }),
    },
}
</script>

<style>

</style>
