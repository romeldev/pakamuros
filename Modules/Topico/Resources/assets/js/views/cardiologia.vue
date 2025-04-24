<template>
    <div>
        <ResourceList ref="resourceList" @click:crud="$refs.resourceForm.open($event)" />
        <ResourceForm ref="resourceForm" @submited="$refs.resourceList.updateItem($event)" />
    </div>
</template>

<script>
import ResourceList from '../components/Atencion/AtencionCardioList.vue'
import ResourceForm from '../components/Ecocardiograma/EcocardiogramaForm.vue'

export default {
    components: {
        ResourceList,
        ResourceForm,
    }
}
</script>

<style>

</style>
