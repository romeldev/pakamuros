<template>
    <div>
        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.openForm($event)"
            :atencion="atencion"
            :estancia="estancia"
            :diagnosticos="diagnosticos"
        />

        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
            :atencion="atencion"
            :estancia="estancia"
            :diagnosticos="diagnosticos"
        />
    </div>
</template>

<script>
import ResourceForm from './SolicitudForm.vue'
import ResourceList from './SolicitudList.vue'

export default {
    props: {
        atencion: { type: Object, default: () => {} },
        estancia: { type: Object, default: () => {} },
        diagnosticos: { type: Array, default: () => [] },
    },

    components: {
        ResourceForm,
        ResourceList,
    },

    mounted() {
    },
}
</script>
