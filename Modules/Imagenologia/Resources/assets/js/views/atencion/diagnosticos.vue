<template>
    <div>
        <!-- Editable {{  ateCeEditable  }} -->
        <Diagnosticos
            :readonly="!ateImgEditable"
            :IdAtencion="atencion.IdAtencion"
            :IdClasificacionDx="1"
            :items="diagnosticos"
            :IdFuenteFinanciamiento="atencion.IdFuenteFinanciamiento"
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
            atencion: (state) => state.imagenologia.atencion.atencion,
            diagnosticos: (state) => state.imagenologia.atencion.diagnosticos,
        }),
    },
}
</script>

<style>

</style>
