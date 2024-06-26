<template>
    <div>
        <ResourceForm ref="resourceForm"
            @submited="$refs.resourceList.updateItem($event)"
            :IdAtencion="IdAtencion"
            :IdClasificacionDx="IdClasificacionDx"
            :SubClasificacionesDx="SubClasificacionesDx"
            :IdFuenteFinanciamiento="IdFuenteFinanciamiento"
            :items="items"
            :OtrasActividades="OtrasActividades"
            :GeneraHis="GeneraHis"
        />
        <ResourceList ref="resourceList"
            :readonly="readonly"
            @click:crud="$refs.resourceForm.open($event)"
            :IdClasificacionDx="IdClasificacionDx"
            :SubClasificacionesDx="SubClasificacionesDx"
            :IdAtencion="IdAtencion"
            :items="items"
            :GeneraHis="GeneraHis"
        />
    </div>
</template>

<script>
import { mapState } from 'vuex'
import ResourceForm from './DiagnosticoForm.vue'
import ResourceList from './DiagnosticoList.vue'


export default {
    props: {
        readonly: { type: Boolean },
        IdAtencion: { type: Number },
        IdClasificacionDx: { type: Number },
        IdFuenteFinanciamiento: { type: Number },
        items: { type: Array, default: () => [] },
        OtrasActividades: { type: Array, default: () => [] },
        GeneraHis: { type: Boolean },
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
