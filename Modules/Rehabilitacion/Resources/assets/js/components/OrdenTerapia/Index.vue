<template>
    <div>
        <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)"
            :Diagnosticos="Diagnosticos" :IdTipoFinanciamiento="IdTipoFinanciamiento"
        />

        <ResourceList ref="ResourceList" @click:crud="$refs.ResourceForm.open($event)"
            :readMode="readMode"
            :IdAtencion="IdAtencion"
            :IdServicio="IdServicio"
            :IdMedico="IdMedico"
            :items="items"
            :loading="loading"
        />
    </div>
</template>

<script>

import ResourceForm from './OrdenTerapiaForm.vue'
import ResourceList from './OrdenTerapiaList.vue'

export default {
    props: {
        readMode: { type: Boolean, default: false },
        IdAtencion: { type: Number },
        IdServicio: { type: Number },
        IdMedico: { type: Number },
        IdTipoFinanciamiento: { type: Number },

        items: { type: Array, default: () => [] },
        loading: { type: Boolean },

        Diagnosticos: { type: Array, default: () => [] },
    },

    components: {
        ResourceForm,
        ResourceList,
    },
}
</script>
