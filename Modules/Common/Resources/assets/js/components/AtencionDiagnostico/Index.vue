<template>
    <div>
        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
            :readMode="readMode"
            :IdClasificacion="IdClasificacion"
            :hideOrden="hideOrden"
            :showLabHis="showLabHis"
        />

        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.openForm($event)"
            :readMode="readMode"
            :IdAtencion="IdAtencion"
            :IdClasificacion="IdClasificacion"

            :items="items"
            :loading="loading"
            :customHeaders="customHeaders"
        />
    </div>
</template>

<script>

import ResourceForm from './AtencionDiagnosticoForm.vue'
import ResourceList from './AtencionDiagnosticoList.vue'

export default {
    props: {
        readMode: { type: Boolean },
        IdAtencion: { type: Number },
        IdClasificacion: { type: Number },

        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false},


        hideOrden: { type: Boolean, default: false},
        showLabHis: { type: Boolean, default: false},
        customHeaders: { type: Array, default: () => [] },
    },

    components: {
        ResourceForm,
        ResourceList,
    },
}
</script>
