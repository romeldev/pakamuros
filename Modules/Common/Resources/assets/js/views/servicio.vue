<!--Seccion para gestionar los servicios asignados al hospital (en la tabla especilidasdes)-->
<template>
    <div class="pt-3">
      <ResourceForm
              ref="ResourceForm"
              :IdEspecialidad="IdEspecialidad"
              @submited="$refs.ResourceList.updateItem($event)"
          />
  
      <ResourceList
              ref="ResourceList"
              :IdEspecialidad="IdEspecialidad"
              @click:crud="$refs.ResourceForm.open($event)"         
          />
    </div>
  </template>
  
   <script>
   import ResourceList from '../components/Servicio/ServicioList.vue'
   import ResourceForm from '../components/Servicio/ServicioForm.vue'
   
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
            IdEspecialidad: 0,
           }
       },
   }
   </script>
   
   <style>
   </style>