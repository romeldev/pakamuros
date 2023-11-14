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
import ResourceForm from './ObservadoForm.vue'
import ResourceList from './ObservadoList.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
    },
}
</script>
