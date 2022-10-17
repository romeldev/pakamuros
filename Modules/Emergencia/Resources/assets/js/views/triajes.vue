<template>
    <div class="pt-3">
        <ResourceList ref="resourceList" @click:crud="$refs.resourceForm.openForm($event)" />
        <ResourceForm ref="resourceForm" @submited="$refs.resourceList.updateItem($event)" />
    </div>
</template>

<script>
import ResourceForm from './../components/Triaje/TriajeForm.vue'
import ResourceList from './../components/Triaje/TriajeList.vue'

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
