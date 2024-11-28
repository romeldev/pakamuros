<template>
    <div>
        <ResourceList ref="ResourceList"
            @click:crud="handleClickCrud($event)"
        />

        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
        />

        <!--SeleccionarAtencion ref="SeleccionarAtencion" @selected="handelSelected($event)" /-->
    </div>
</template>

<script>
import ResourceForm from './HisForm.vue'
import ResourceList from './HisList.vue'
//import SeleccionarAtencion from './SeleccionarAtencion.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
        //SeleccionarAtencion,
    },

    mounted() {
        // this.$refs.SeleccionarAtencion.open()
    },

    methods: {
        handleClickCrud({action, item, meta}){
            /*if(action=='create'){
                this.$refs.SeleccionarAtencion.open()
            }else{*/
            //console.log('meta5555::'+JSON.stringify(meta))
            
                this.$refs.ResourceForm.open({action, item, meta})
            //}
        },

        handelSelected(data){
            this.$refs.ResourceForm.open({action: 'create', item: data})
        }
    }
}
</script>
