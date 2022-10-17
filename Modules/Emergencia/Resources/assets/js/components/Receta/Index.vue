<template>
    <div>
        <ResourceList ref="resourceList" @click:crud="$refs.resourceForm.openForm($event)" />
        <ResourceForm ref="resourceForm" @submited="$refs.resourceList.updateItem($event)" />
    </div>
</template>

<script>
import ResourceForm from './RecetaForm.vue'
import ResourceList from './RecetaList.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
    },

    methods: {
        getData(IdAtencion) {
            this.$refs.resourceList.getData(IdAtencion)
        }
    }
}
</script>