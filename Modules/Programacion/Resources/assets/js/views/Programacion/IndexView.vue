<template>
  <div class="pt-3">
    <ResourceForm
            ref="ResourceForm"
            :IdProgramacionAsistencial="IdProgramacionAsistencial"
            @submited="$refs.ResourceList.updateItem($event)"
        />

    <ResourceList
            ref="ResourceList"
            :IdProgramacionAsistencial="IdProgramacionAsistencial"
            @click:crud="$refs.ResourceForm.open($event)"         
        />
  </div>
</template>

<script>
import ResourceList from './../../components/Programacion/ProgramacionList.vue'
import ResourceForm from './../../components/Programacion/ProgramacionForm.vue'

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
            IdProgramacionAsistencial: 0,
        }
    },
}
</script>

<style>
</style>