<template>
  <div class="pt-3">
    <ResourceForm
            ref="ResourceForm"
            :IdTurno="IdTurno"
            @submited="$refs.ResourceList.updateItem($event)"
        />

    <ResourceList
            ref="ResourceList"
            :IdTurno="IdTurno"
            @click:crud="$refs.ResourceForm.open($event)"         
        />
  </div>
</template>

<script>
import ResourceList from './../../components/Turno/TurnoList.vue'
import ResourceForm from './../../components/Turno/TurnoForm.vue'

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
            IdTurno: 0,
        }
    },
}
</script>

<style>
</style>