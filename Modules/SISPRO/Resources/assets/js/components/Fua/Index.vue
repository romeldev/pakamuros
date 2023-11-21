<template>
    <div>
        <ResourceList ref="ResourceList"
            @click:crud="handleClickCrud($event)"
        />

        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
        />

        <SeleccionarAtencion ref="SeleccionarAtencion" @selected="handelSelected($event)" />
    </div>
</template>

<script>
import ResourceForm from './FuaForm.vue'
import ResourceList from './FuaList.vue'
import SeleccionarAtencion from './SeleccionarAtencion.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
        SeleccionarAtencion,
    },

    mounted() {

        // this.$nextTick(() => {
        //     this.$refs.ResourceForm.open({action: 'create'})
        // })
    },

    methods: {
        handleClickCrud({action, item}){
            if(action=='create'){
                this.$refs.SeleccionarAtencion.open()
            }else{
                this.$refs.ResourceForm.open({action, item})
            }
        },

        handelSelected(data){
            this.$refs.ResourceForm.open({action: 'create', item: data})
        }
    }
}
</script>
