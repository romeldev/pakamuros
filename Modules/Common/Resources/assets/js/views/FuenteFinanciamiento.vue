<template>
    <div class="pa-3">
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
  import ResourceList from '../components/FuenteFinanciamiento/FuenteFinanciamientoList.vue'
  import ResourceForm from '../components/FuenteFinanciamiento/FuenteFinanciamientoForm.vue'
  
  export default {
      components:{
          ResourceList,
          ResourceForm,
      }

  }
  </script>
  
  <style>
  </style>