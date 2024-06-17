<template>
    <div>
        <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)"
            :IdAtencion="IdAtencion"
        />

        <ResourceList ref="ResourceList" @click:crud="$refs.ResourceForm.open($event)"
            :IdAtencion="IdAtencion"
            :Atencion="Atencion"
            :readMode="readMode"
        />
    </div>
</template>

<script>

import ResourceForm from './BalanceForm.vue'
import ResourceList from './BalanceList.vue'

export default {
    props: {
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
    },

    components: {
        ResourceForm,
        ResourceList,
    },

    mounted(){
        //console.log('idatencion::'+this.IdAtencion);
        
    },

    
    /*computed: {
        ...mapState({
            atencion: (state) => state.enfermeria.atencion.atencion,
        }),
    },*/
}
</script>
