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
            :HisProgramas="HisProgramas"
        />
        <ResourceList ref="resourceList"
            :readonly="readonly"
            @click:crud="$refs.resourceForm.open($event)"
            :IdClasificacionDx="IdClasificacionDx"
            :SubClasificacionesDx="SubClasificacionesDx"
            :IdAtencion="IdAtencion"
            :items="items"
            :HisProgramas="HisProgramas"
        />
    </div>
</template>

<script>
import { mapState } from 'vuex'
import ResourceForm from './DiagnosticoEgresoForm.vue'
import ResourceList from './DiagnosticoEgresoList.vue'


export default {
    props: {
        readonly: { type: Boolean },
        IdAtencion: { type: Number },
        IdClasificacionDx: { type: Number },
        IdFuenteFinanciamiento: { type: Number },
        items: { type: Array, default: () => [] },
        OtrasActividades: { type: Array, default: () => [] },
        HisProgramas: { type: Boolean },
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
