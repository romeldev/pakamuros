<template>
  <div class="pt-3">
    <ResourceForm
            ref="ResourceForm"
            :IdExamenPlantilla="IdExamenPlantilla"
            @submited="$refs.ResourceList.updateItem($event)"
        />

    <ResourceList
            ref="ResourceList"
            :IdExamenPlantilla="IdExamenPlantilla"
            @click:crud="$refs.ResourceForm.open($event)"         
        />
  </div>
</template>

<script>
import ResourceList from './../../components/CargaFua/CargaFuaList.vue'
import ResourceForm from './../../components/CargaFua/CargaFuaForm.vue'

export default {
    components:{
        ResourceList,
        ResourceForm,
    },

    methods:{
      modal(data){
        console.log('modal', data);
      }
    },
    data() {
        return {
          IdExamenPlantilla: 0,
        }
    },
}
</script>

<style>
</style>