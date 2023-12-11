<template>
  <div class="pt-3">
    <ResourceForm
            ref="ResourceForm"
            :IdPeriodoProgramacion="IdPeriodoProgramacion"
            @submited="$refs.ResourceList.updateItem($event)"
        />

    <ResourceList
            ref="ResourceList"
            :IdPeriodoProgramacion="IdPeriodoProgramacion"
            @click:crud="$refs.ResourceForm.open($event)"         
        />
  </div>
</template>

<script>
import ResourceList from './../../components/Periodo/PeriodoList.vue'
import ResourceForm from './../../components/Periodo/PeriodoForm.vue'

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
            IdPeriodoProgramacion: 0,
        }
    },
}
</script>

<style>
</style>