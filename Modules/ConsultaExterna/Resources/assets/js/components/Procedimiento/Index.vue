<template>
    <div>
        <ResourceForm ref="resourceForm"
            @submited="$refs.resourceList.updateItem($event)"
            :readonly="readonly"
            :IdTipoFinanciamiento="IdTipoFinanciamiento"
            :IdPuntoCarga="IdPuntoCarga"
            :diagnosticos="diagnosticos"
            :IdClasificacionDx="IdClasificacionDx"
            :SubClasificacionesDx="SubClasificacionesDx"
            :HisProgramas="HisProgramas"
            :IdServicioIngreso="IdServicioIngreso"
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
import { mapState } from 'vuex'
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
        IdClasificacionDx: { type: Number },
        HisProgramas: { type: Boolean },  
        IdServicioIngreso: { type: Number},
    },

    components: {
        ResourceForm,
        ResourceList,
    },

    computed: {
        ...mapState({
            SubClasificacionesDx: state => state.repo.maestras.subclasificacionesDx,
        }),
    },
}
</script>
