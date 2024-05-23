<template>
    <div>
        <ResourceForm ref="resourceForm"
            @submited="$refs.resourceList.updateItem($event)"
        />
        <ResourceList ref="resourceList"
            @click:crud="$refs.resourceForm.open($event)"
        />
    </div>
</template>

<script>
import ResourceForm from './AuditoriaForm.vue'
import ResourceList from './AuditoriaList.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
    },
}
</script>
