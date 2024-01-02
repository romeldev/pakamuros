<template>
    <div class="pt-3">
      <ResourceForm
              ref="ResourceForm"
              :IdUpsDepartamentosHospital="IdUpsDepartamentosHospital"
              @submited="$refs.ResourceList.updateItem($event)"
          />
  
      <ResourceList
              ref="ResourceList"
              :IdUpsDepartamentosHospital="IdUpsDepartamentosHospital"
              @click:crud="$refs.ResourceForm.open($event)"         
          />
    </div>
  </template>
  
  <script>
  import ResourceList from '../components/PuntoCarga/PuntoCargaList.vue'
  import ResourceForm from '../components/PuntoCarga/PuntoCargaForm.vue'
  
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
            IdUpsDepartamentosHospital: 0,
          }
      },
  }
  </script>
  
  <style>
  </style>