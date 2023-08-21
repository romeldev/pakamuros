<template>

    <v-row>
        <!-- Diagnosticos -->
        <v-col cols="12">
            <Diagnosticos ref="Interconsultas"
                :IdAtencion="atencion.IdAtencion"
                :items="diagnosticos"
                :loading="loading"
                :IdClasificacionDx="1"
            />
        </v-col>
        
        <!-- DestinoAtencion -->
        <v-col cols="12">
            <DestinoAtencion />
        </v-col>
    </v-row>
</template>

<script>
import {mapState} from 'vuex'
import Diagnosticos from '../../components/Diagnostico/Index.vue'

import DestinoAtencion from '../../components/DestinoAtencion/Index.vue'

export default {
    components: {
        Diagnosticos,
        DestinoAtencion,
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
