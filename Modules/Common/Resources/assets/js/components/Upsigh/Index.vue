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

import ResourceForm from './UpsighForm.vue'
import ResourceList from './UpsighList.vue'

export default {
    components: {
        ResourceList,
        ResourceForm,
    },
}
</script>

<style>

</style>