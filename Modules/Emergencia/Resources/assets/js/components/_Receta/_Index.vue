<template>
    <div>
        <ResourceList :IdAtencion="IdAtencion" ref="resourceList" @click:crud="$refs.resourceForm.openForm($event)" />
        <ResourceForm :IdAtencion="IdAtencion" ref="resourceForm" @submited="$refs.resourceList.updateItem($event)" />
    </div>
</template>

<script>
import ResourceForm from './_RecetaForm.vue'
import ResourceList from './_RecetaList.vue'

export default {
    props: {
        IdAtencion: { type: Number }
    },

    components: {
        ResourceForm,
        ResourceList,
    },

    methods: {
        getData() {
            this.$refs.resourceList.getData()
        }
    }
}
</script>
