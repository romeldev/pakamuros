<template>
    <div>
        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.openForm($event)"
            :atencion="atencion"
            :estancia="estancia"
            :diagnosticos="diagnosticos"
            :IdEvolucion="IdEvolucion"
        />

        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
            :atencion="atencion"
            :estancia="estancia"
            :diagnosticos="diagnosticos"
            @generaTicket="$refs.ResourceList.generaTicket($event)"
            @generaPrescripcion="$refs.ResourceList.generaPrescripcion($event)"
        />
    </div>
</template>

<script>
import ResourceForm from './RecetaFarmForm.vue'
import ResourceList from './RecetaFarmList.vue'

export default {
    props: {
        atencion: { type: Object, default: () => {} },
        estancia: { type: Object, default: () => {} },
        diagnosticos: { type: Array, default: () => [] },
        IdEvolucion: { type: Number },
    },

    components: {
        ResourceForm,
        ResourceList,
    },
}
</script>
