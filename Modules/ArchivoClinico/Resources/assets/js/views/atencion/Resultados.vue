<template>
    <v-row class="ml-1 mr-1" dense>
        <template v-for="(row, index) in puntosCarga">
            <v-col cols="12" sm="6" :key="index">
                <Resultados :atencion="atencion" :items="atencion.Files" :idPuntoCarga="row.id" :title="row.title"
                    :icon="row.icon" :permissions="permissions"/>
            </v-col>
        </template>
    </v-row>
</template>

<script>
import { mapState } from 'vuex'
import Resultados from '@moduleCommon/components/Resultados/Index.vue'
export default {
    components: {
        Resultados
    },
    data: () => ({
        permissions: "KA.RI",
        puntosCarga: [
            { id: 3, title: 'ANATOMIA PATOLOGICA', icon: "mdi-biohazard" },
            { id: 20, title: 'ECOGRAFÍA GENERAL', icon: "mdi-human-male-height" },
            { id: 21, title: 'RAYOS X', icon: "mdi-radiology-box-outline" },
            { id: 22, title: 'TOMOGRAFÍA', icon: "mdi-brain" },
            { id: 23, title: 'ECOGRAFÍA OBSTETRICA', icon: "mdi-mother-nurse" },
            { id: 573, title: 'CENTRO QUIRÚRGICO', icon: "mdi-box-cutter" },
        ]
    }),
    computed: {
        ...mapState({
            atencion: (state) => state.archivo.atencion.atencion,
        }),
        readMode(){
            return this.$can('KA.RISC')
        }
    },
}
</script>

<style></style>
