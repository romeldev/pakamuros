<template>
    <div>
        <!-- Editable {{  ateCeEditable  }} -->
        <Diagnosticos
            :readonly="!ateCeEditable"
            :IdAtencion="atencion.IdAtencion"
            :IdClasificacionDx="1"
            :items="diagnosticos"
            :IdFuenteFinanciamiento="atencion.IdFuenteFinanciamiento"
            :OtrasActividades="OtrasActividades"
            :HisProgramas="atencion.HisProgramas"
        />
    </div>
</template>

<script>

import { mapState } from 'vuex'
import Diagnosticos from '../../components/Diagnostico/Index.vue'

export default {
    components: {
        Diagnosticos,
    },

    computed: {
        ...mapState({
            atencion: (state) => state.topico.atencion.atencion,
            diagnosticos: (state) => state.topico.atencion.diagnosticos,
            OtrasActividades: state => state.topico.atencion.otrasActividades, //agregado
        }),
    },
}
</script>

<style>

</style>
