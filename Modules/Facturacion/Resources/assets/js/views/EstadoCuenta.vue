<template>
    <div class="pa-3">
        <ResourceForm
              ref="ResourceForm"
        />
  
      <ResourceList
              ref="ResourceList"
              @click:view="$refs.ResourceForm.open($event)"         
          />
    </div>
  </template>
  
  <script>
  import ResourceList from '../components/Facturacion/EstadoCuentaList.vue'
  import ResourceForm from '../components/Facturacion/EstadoCuentaForm.vue'
  
  export default {
      components:{
          ResourceList,
          ResourceForm,
      }

  }
  </script>
  
  <style>
  </style>