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
import Diagnosticos from '../../components/Diagnostico2/Index.vue'

export default {
    components: {
        Diagnosticos,
    },

    computed: {
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,
            diagnosticos: (state) => state.externa.atencion.diagnosticos,
            OtrasActividades: state => state.externa.atencion.otrasActividades, //agregado
        }),
    },
}
</script>

<style>

</style>
