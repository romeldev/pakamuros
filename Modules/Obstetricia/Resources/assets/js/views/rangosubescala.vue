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
import ResourceList from './../components/RangoSubEscala/RangoSubEscalaList.vue'
import ResourceForm from './../components/RangoSubEscala/RangoSubEscalaForm.vue'

export default {
    components: {
        ResourceList,
        ResourceForm,
    }
}
</script>

<style>

</style>
