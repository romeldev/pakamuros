<template>
    <div>
        <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)"
            :IdClasificacion="IdClasificacion"
            :readMode="readMode"
        />

        <ResourceList ref="ResourceList" @click:crud="$refs.ResourceForm.openForm($event)"
            :IdEvolucion="IdEvolucion"
            :IdClasificacion="IdClasificacion"
            @update:diagnosticos="$emit('update:diagnosticos', $event)"
            :readMode="readMode"
        />
    </div>
</template>

<script>

import ResourceForm from './EvolucionDiagnosticoForm.vue'
import ResourceList from './EvolucionDiagnosticoList.vue'

export default {
    props: {
        IdEvolucion: { type: Number },
        readMode: { type: Boolean },
    },

    components: {
        ResourceForm,
        ResourceList,
    },

    data() {
        return {
            IdClasificacion: 7, // Evolucion Medica
        }
    },
}
</script>
