<template>
  <div class="pt-3">   
    <ResourceForm
            ref="ResourceForm"   
            :IdProgramacion="IdProgramacion"       
            @submited="$refs.ResourceList.updateItem($event)"
        />
    <ResourceList
            ref="ResourceList"          
            :IdProgramacion="IdProgramacion"
            @click:crud="$refs.ResourceForm.open($event)"         
        />
  </div>
</template>

<script>
import ResourceList from './../../components/Programacion/ProgramacionList.vue'
import ResourceForm from '../../components/Programacion/VisorForm.vue'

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
            IdProgramacion: 0,
        }
    },
}
</script>

<style>
</style>