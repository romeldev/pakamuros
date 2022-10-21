<template>
    <div>
        <ResourceList ref="resourceList" @click:crud="$refs.resourceForm.openForm($event)" />
        <ResourceForm ref="resourceForm" @submited="$refs.resourceList.updateItem($event)" />
    </div>
</template>

<script>
import ResourceList from './../components/Adminision/AdmisionList.vue'
import ResourceForm from './../components/Adminision/AdmisionForm.vue'

export default {
    components: {
        ResourceList,
        ResourceForm,
    }
}
</script>

<style>

</style>
