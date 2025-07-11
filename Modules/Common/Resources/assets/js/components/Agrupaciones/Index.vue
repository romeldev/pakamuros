<template>
  <div>
    <ResourceForm ref = "ResourceForm"
        @submited = "$refs.ResourceList.updateItem($event)"
    />
    <ResourceList ref = "ResourceList"
        @click:crud= "$refs.ResourceForm.open($event)"
    />
  </div>
</template>

<script>

import ResourceForm from './AgrupacionesForm.vue'
import ResourceList from './AgrupacionesList.vue'

export default {
    components: {
        ResourceList,
        ResourceForm,
    },
}
</script>

<style>

</style>