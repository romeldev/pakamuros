<template>
    <div>
        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.open($event)"
        />

        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
        />
    </div>
</template>

<script>
import ResourceForm from './ConsumoServicioForm.vue'
import ResourceList from './ConsumoServicioList.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
    },
}
</script>
