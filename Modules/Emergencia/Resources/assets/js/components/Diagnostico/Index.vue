<template>
    <div>
        <ResourceList ref="resourceList" @click:crud="$refs.resourceForm.openForm($event)" />
        <ResourceForm ref="resourceForm" @submited="$refs.resourceList.updateItem($event)" />
    </div>
</template>

<script>
import ResourceForm from './DiagnosticoForm.vue'
import ResourceList from './DiagnosticoList.vue'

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