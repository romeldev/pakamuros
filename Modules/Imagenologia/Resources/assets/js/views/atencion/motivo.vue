<template>
    <v-row>
        <v-col cols="12" sm="8">
            <Diagnosticos
                :readonly="!ateImgEditable"
                :IdAtencion="atencion.IdAtencion"
                :IdClasificacionDx="1"
                :items="diagnosticos"
                :IdFuenteFinanciamiento="atencion.IdFuenteFinanciamiento"
                :HisProgramas="atencion.HisProgramas"
            />
        </v-col>

        <v-col cols="12" sm="4">
            <v-textarea clearable
                filled
                auto-grow
                class="mx-2"
                background-color="grey lighten-5"
                label="Descripción"
                rows="3"
                append-icon="mdi-comment"
                shaped
                hide-details="auto"
                ></v-textarea>
            <div class="text-right mt-2">
                <v-btn color="primary" dark small>
                Guardar
                </v-btn>
            </div>
        </v-col>
    </v-row>
    
</template>

<script>

import { mapState } from 'vuex'
import Diagnosticos from '@moduleCE/components/Diagnostico2/Index.vue'
//import Diagnosticos from '../../components/Diagnostico/Index.vue'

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
