<template>
    <div>
        <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)"
            :Diagnosticos="Diagnosticos" :SubClasificacionesDx="SubClasificacionesDx" :IdClasificacionDx="1"
        />

        <ResourceList ref="ResourceList" @click:crud="$refs.ResourceForm.open($event)"
            :readMode="readMode"
            :IdAtencion="IdAtencion"
            :IdServicio="IdServicio"
            :IdMedico="IdMedico"
            :items="items"
            :Diagnosticos="Diagnosticos"
            :loading="loading"
            
        />
    </div>
</template>
<!-- v-if="Diagnosticos.length == 0" -->
<script>

import ResourceForm from '../components/OtrasActividades/OtrasActividadesForm.vue'
import ResourceList from '../components/OtrasActividades/OtrasActividadesList.vue'

export default {
    props: {
        readMode: { type: Boolean, default: false },
        IdAtencion: { type: Number },
        IdServicio: { type: Number },
        IdMedico: { type: Number },

        items: { type: Array, default: () => [] },
        loading: { type: Boolean },

        Diagnosticos: { type: Array, default: () => [] },
        SubClasificacionesDx: { type: Array, default: () => [] },
    },

    components: {
        ResourceForm,
        ResourceList,
    },
}
</script>
