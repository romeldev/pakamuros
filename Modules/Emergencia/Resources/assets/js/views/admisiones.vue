<template>
    <div>
        <ResourceList ref="resourceList" @click:crud="$refs.resourceForm.openForm($event)" />
        <ResourceForm ref="resourceForm" @submited="$refs.resourceList.updateItem($event)" />
    </div>
</template>

<script>
import ResourceList from './../components/Admision/AdmisionList.vue'
import ResourceForm from './../components/Admision/AdmisionForm.vue'

export default {
    components: {
        ResourceList,
        ResourceForm,
    }
}
</script>

<style>

</style>
