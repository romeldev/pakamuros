<template>
    <v-row>
        <v-col cols="12" sm="12">
            <ResourceForm ref="resourceForm" 
                   @submited="$refs.resourceList.updateItem($event)" 
                   :readonly="readonly"
                   :IdTipoFinanciamiento="IdTipoFinanciamiento" 
                   :IdPuntoCarga="IdPuntoCarga" 
                   :diagnosticos="diagnosticos"
                    class="pa-3" :IdServicio="IdServicio" />

            <ResourceList ref="resourceList" 
                   @click:crud="$refs.resourceForm.open($event)" 
                   :readonly="readonly"
                   :IdAtencion="IdAtencion" 
                   :items="items" 
                   :IdEvolucion="IdEvolucion" />
        </v-col>
        <v-col cols="12" sm="12">
            <ReporteAnestesiologoList  formKey="ReporteAnestesiologoList" 
                   :IdAtencion="IdAtencion" 
                   />
        </v-col>
    </v-row>
</template>

<script>
import ResourceForm from './ProcedimientoForm.vue'
import ResourceList from './ProcedimientoList.vue'
import ReporteAnestesiologoList from '../../../../../../CentroQuirurgico/Resources/assets/js/views/atencion/historialAnestesio.vue'

export default {
    props: {
        readonly: { type: Boolean },
        IdAtencion: { type: Number },
        IdTipoFinanciamiento: { type: Number },
        IdPuntoCarga: { type: Number },
        items: { type: Array, default: () => [] },
        diagnosticos: { type: Array, default: () => [] },
        IdServicio: { type: Number },
        IdEvolucion: { type: Number },
    },

    components: {
        ResourceForm,
        ResourceList,
        ReporteAnestesiologoList
    },

}
</script>
