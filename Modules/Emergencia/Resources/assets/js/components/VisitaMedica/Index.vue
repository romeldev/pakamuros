<template>
    <div>
        <ResourceList ref="ResourceList" @click:crud="$refs.ResourceForm.openForm($event)"
            :atencion="atencion"
            :estancia="estancia"
        />
        <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)"

        />
    </div>
</template>

<script>
import ResourceForm from './VisitaMedicaForm.vue'
import ResourceList from './VisitaMedicaList.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
    },

    props: {
        atencion: { type: Object, default: () => {} },
        estancia: { type: Object, default: () => {} },
    },
}
</script>
