<template>
    <div class="pa-3">

      <ResourceList
              ref="ResourceList"   
          />
    </div>
  </template>
  
  <script>
  import ResourceList from '../components/Cupos/CuposOcupadosList.vue'
  
  export default {
      components:{
            ResourceList
      },
  }
  </script>
  
  <style>
  </style>