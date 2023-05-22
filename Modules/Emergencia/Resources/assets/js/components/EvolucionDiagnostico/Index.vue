<template>
    <div>
        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
            :IdClasificacion="IdClasificacion"
            :readMode="readMode"
        />

        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.openForm($event)"
            
            :readMode="readMode"
            :IdEvolucion="IdEvolucion"
            :IdClasificacion="IdClasificacion"

            :items="items"
            :loading="loading"
        />
    </div>
</template>

<script>

import ResourceForm from './EvolucionDiagnosticoForm.vue'
import ResourceList from './EvolucionDiagnosticoList.vue'

export default {
    props: {
        readMode: { type: Boolean },
        IdClasificacion: { type: Number },
        IdEvolucion: { type: Number },

        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },
    },

    components: {
        ResourceForm,
        ResourceList,
    },
}
</script>
