<template>
    <div>

        <ResourceForm ref="resourceForm" @submited="$refs.resourceList.updateItem($event)"
            :IdTipoFinanciamiento="IdTipoFinanciamiento"
            :IdPuntoCarga="IdPuntoCarga"
            :diagnosticos="diagnosticos"
            class="pa-3"
        />
        <ResourceList ref="resourceList" @click:crud="$refs.resourceForm.open($event)"
            :IdAtencion="IdAtencion"
            :items="items"
        />
    </div>
</template>

<script>
import ResourceForm from './ProcedimientoForm.vue'
import ResourceList from './ProcedimientoList.vue'

export default {
    props: {
        IdAtencion: { type: Number },
        IdTipoFinanciamiento: { type: Number },
        IdPuntoCarga: { type: Number },
        items: { type: Array, default: () => [] },
        diagnosticos: { type: Array, default: () => [] },
    },

    components: {
        ResourceForm,
        ResourceList,
    },
}
</script>
