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
import ResourceForm from './RolForm.vue'
import ResourceList from './RolList.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
    },
}
</script>
