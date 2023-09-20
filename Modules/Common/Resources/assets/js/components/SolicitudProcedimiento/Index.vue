<template>
    <div>

        <ResourceForm ref="resourceForm" @submited="$refs.resourceList.updateItem($event)"
            :IdTipoFinanciamiento="IdTipoFinanciamiento"
            :IdPuntoCarga="IdPuntoCarga"
            :diagnosticos="diagnosticos"
            class="pa-3"
        />
        <ResourceList ref="resourceList" @click:crud="$refs.resourceForm.open($event)"
            :IdCuenta="IdCuenta"
            :items="items"
        />
    </div>
</template>

<script>
import ResourceForm from './SolicitudProcedimientoForm.vue'
import ResourceList from './SolicitudProcedimientoList.vue'

export default {
    props: {
        IdCuenta: { type: Number },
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
