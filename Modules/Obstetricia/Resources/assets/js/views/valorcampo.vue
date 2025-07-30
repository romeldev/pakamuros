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
import ResourceList from './../components/ValorCampo/ValorCampoList.vue'
import ResourceForm from './../components/ValorCampo/ValorCampoForm.vue'

export default {
    components: {
        ResourceList,
        ResourceForm,
    }
}
</script>

<style>

</style>
