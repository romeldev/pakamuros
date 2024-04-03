<template>
    <div>
        <ResourceForm ref="resourceForm"
            @submited="$refs.resourceList.updateItem($event)"
            :readonly="readonly"
            :IdTipoFinanciamiento="IdTipoFinanciamiento"
            :IdPuntoCarga="IdPuntoCarga"
            :diagnosticos="diagnosticos"
            :IdCuenta="IdCuenta"
            class="pa-3"
        />
        <ResourceList ref="resourceList"
            @click:crud="$refs.resourceForm.open($event)"
            :readonly="readonly"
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
        readonly: { type: Boolean },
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
