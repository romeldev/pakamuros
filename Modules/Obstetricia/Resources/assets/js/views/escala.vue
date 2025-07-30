<template>
    <div>
        <ResourceForm
              ref="ResourceForm"
              @submited="$refs.ResourceList.updateItem($event)"
          />

      <ResourceList
              ref="ResourceList"
              @click:crud="$refs.ResourceForm.open($event)"
          />
    </div>
</template>

<script>
import ResourceList from './../components/Escala/EscalaList.vue'
import ResourceForm from './../components/Escala/EscalaForm.vue'

export default {
    components: {
        ResourceList,
        ResourceForm,
    }
}
</script>

<style>

</style>
