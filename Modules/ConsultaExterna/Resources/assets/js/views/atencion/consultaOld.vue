<template>
    <v-row>
        <!-- Antecedentes -->
        <v-col cols="12" sm="6">
            <Antecedentes ref="Antecedentes"
                :IdAtencion="atencion.IdAtencion"
                :Antecedentes="atencion.Antecedentes"
            />
        </v-col>

        <!-- Anamnesis -->
        <v-col cols="12" sm="6">
            <Anamnesis ref="Anamnesis"
                :IdAtencion="atencion.IdAtencion"
                :Anamnesis="atencion.Anamnesis"
            />
        </v-col>

         <!-- ExamenFisico -->
        <v-col cols="12" sm="6">
            <ExamenFisico ref="ExamenFisico"
                :IdAtencion="atencion.IdAtencion"
                :ExamenFisico="atencion.ExamenFisico"
            />
        </v-col>

        <!-- Diagnosticos -->
        <v-col cols="12" sm="6">
            <Diagnosticos ref="Interconsultas"
                :IdAtencion="atencion.IdAtencion"
                :items="diagnosticos"
                :IdClasificacionDx="1"
            />
        </v-col>
    </v-row>
</template>

<script>
import { mapState } from 'vuex'
import Antecedentes from '../../components/Antecedentes/Index.vue'
import Anamnesis from '../../components/Anamnesis/Index.vue'
import ExamenFisico from '../../components/ExamenFisico/Index.vue'
import Diagnosticos from '../../components/Diagnosticos/Index.vue'


export default {
    components: {
        Antecedentes,
        Anamnesis,
        ExamenFisico,
        Diagnosticos,
    },

    data() {
        return {

        }
    },

    computed: {
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,
            diagnosticos: (state) => state.externa.atencion.diagnosticos,
        }),
    },
}
</script>

<style>

</style>