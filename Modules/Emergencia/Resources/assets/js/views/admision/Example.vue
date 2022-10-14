<template>
    <div class="mt-5">
        <input type="text" value="texto de prueba" class="input-row">
        <br>
        <br>
        <ResourceList ref="resourceList" @click:crud="$refs.resourceForm.openForm($event)" />
        <ResourceForm ref="resourceForm" @submited="$refs.resourceList.updateItem($event)" />
    </div>
</template>

<script>
import ResourceForm from '../atenciones/components/Receta/RecetaForm.vue'
import ResourceList from '../atenciones/components/Receta/RecetaList.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
    },
}
</script>

<style scoped>
    
</style>
