<template>
    <v-row>
        <v-col cols="12">
            <ResourceList ref="resourceList" @click:crud="$refs.resourceForm.openForm($event)"
                :SubClasificacionesDx="SubClasificacionesDx"
                :IdAtencion="IdAtencion"
                :items="items"
            >
                <template v-slot:form>
                    <ResourceForm ref="resourceForm" @submited="$refs.resourceList.updateItem($event)"
                        :IdAtencion="IdAtencion"
                        :IdClasificacionDx="IdClasificacionDx"
                        :SubClasificacionesDx="SubClasificacionesDx"
                        class="pa-3"
                    />
                </template>
            </ResourceList>
        </v-col>
    </v-row>
</template>

<script>
import { mapState } from 'vuex'
import ResourceForm from './DiagnosticoForm.vue'
import ResourceList from './DiagnosticoList.vue'


export default {
    props: {
        IdAtencion: { type: Number },
        IdClasificacionDx: { type: Number },
        items: { type: Array, default: () => [] },
    },

    components: {
        ResourceForm,
        ResourceList,
    },

    computed: {
        ...mapState({
            SubClasificacionesDx: state => state.repo.maestras.subclasificacionesDx,
        }),
    },
}
</script>
