<template>
    <div>
        <!-- Editable {{  ateCeEditable  }} -->
        <v-row>
            <!-- <v-col cols="12" sm="12" md="6">
                <Recetas
                    :paciente="paciente || {}"
                    :readonly="!ateRehEditable"
                    :IdAtencion="atencion.IdAtencion"
                    :IdClasificacionDx="1"
                    :items="diagnosticos"
                    :IdFuenteFinanciamiento="atencion.IdFuenteFinanciamiento"
                    :OtrasActividades="OtrasActividades"
                    :HisProgramas="atencion.HisProgramas"
                />
            </v-col> -->
            <v-col cols="12" sm="12" md="12">
                <Diagnosticos
                    :readonly="!ateRehEditable"
                    :IdAtencion="atencion.IdAtencion"
                    :IdClasificacionDx="1"
                    :items="diagnosticos"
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
import Diagnosticos from '../../components/Diagnostico/Index.vue'
// import Recetas from '../../components/Diagnostico/RecetasList.vue'

export default {
    components: {
        Diagnosticos,
        // Recetas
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
