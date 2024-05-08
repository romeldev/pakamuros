<template>
    <div>
        <ResourceForm ref="resourceForm"
            @submited="$refs.resourceList.updateItem($event)"
            :readonly="readonly"
            :IdTipoFinanciamiento="IdTipoFinanciamiento"
            :IdPuntoCarga="IdPuntoCarga"
            :diagnosticos="diagnosticos"
            
          
            class="pa-3"
        />
        <ResourceList ref="resourceList"
            @click:crud="$refs.resourceForm.open($event)"
            :readonly="readonly"
            :IdAtencion="IdAtencion"
            :items="items"
            :atencion="atencion"            
        />
    </div>
</template>

<script>
import ResourceForm from './ProcedimientoForm.vue'
import ResourceList from './ProcedimientoList.vue'

export default {
    props: {
        readonly: { type: Boolean },
        IdAtencion: { type: Number },
        IdTipoFinanciamiento: { type: Number },
        IdPuntoCarga: { type: Number },
        items: { type: Array, default: () => [] },
        diagnosticos: { type: Array, default: () => [] },      
        atencion:{type:Object,default:()=>{}},  
    },

    components: {
        ResourceForm,
        ResourceList,
    },
}
</script>
