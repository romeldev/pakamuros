<template>
    <v-row class="px-3">
        <!-- ExamenFisico -->
        <v-col cols="12" sm="6">
            <ExamenFisico ref="ExamenFisico"
                :IdAtencion="atencion.IdAtencion"
                :Antecedentes="atencion.Antecedentes"
            />
        </v-col>

        <!-- Antecedentes -->
        <v-col cols="12" sm="6">
            <Antecedentes ref="Antecedentes"
                :IdAtencion="atencion.IdAtencion"
                :Antecedentes="atencion.Antecedentes"
            />
        </v-col>

        <!-- Diagnosticos -->
        <v-col cols="12" sm="6">
            <Diagnosticos ref="Interconsultas"
                :IdAtencion="atencion.IdAtencion"
                :items="diagnosticos"
                :loading="loading"
                :IdClasificacionDx="1"
            />
        </v-col>

        <!-- Recetas -->
        <v-col cols="12" sm="6">
            <Recetas ref="Recetas"
                :atencion="atencion"
                :diagnosticos="diagnosticos"
                :IdMedico="atencion.IdMedicoIngreso"
                :IdServicio="atencion.IdServicioIngreso"
                :items="recetasFarm"
                :IdFarmacia="8"
            />
        </v-col>

        <!-- DestinoAtencion -->
        <v-col cols="12">
            <DestinoAtencion
                :IdAtencion="atencion.IdAtencion"
                :Egreso="atencion.Egreso"
            />
        </v-col>
    </v-row>
</template>

<script>
import {mapState} from 'vuex'
import Diagnosticos from '../../components/Diagnosticos/Index.vue'
import DestinoAtencion from '../../components/DestinoAtencion/Index.vue'
import Recetas from '../../components/Receta/Index.vue'
import Antecedentes from '../../components/Antecedentes/Index.vue'
import ExamenFisico from '../../components/ExamenFisico/Index.vue'


export default {
    components: {
        Diagnosticos,
        DestinoAtencion,
        Recetas,
        Antecedentes,
        ExamenFisico,
    },

    data() {
        return {
            items: [],
            loading: false,

            headers: [
                { text: 'CIE', value: 'Codigo' },
                { text: 'Descripcion', value: 'Diagnostico' },
                { text: 'Tipo', value: 'SubClasificacionDx' },
                { text: 'Lab(HIS)', value: 'LabConfHIS' },
                { text: 'CPres', value: 'LabConfHIS' },
                { text: 'Grupo', value: 'GrupoHIS' },
                { text: 'SubGrupo', value: 'SubGrupoHIS' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],
        }
    },

    computed: {
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,
            diagnosticos: (state) => state.externa.atencion.diagnosticos,
            recetasFarm: (state) => state.externa.atencion.recetasFarm,
        }),

        canEdit(){
            const esMedicoIngreso = this.$user().IdMedico && this.$user().IdMedico==this.atencion.IdMedicoIngreso
            return esMedicoIngreso
        },
    },
}
</script>

<style>

</style>
