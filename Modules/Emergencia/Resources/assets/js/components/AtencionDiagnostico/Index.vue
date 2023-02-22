<template>
    <div>
        <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)"
            :readMode="readMode"
        />

        <ResourceList ref="ResourceList" @click:crud="$refs.ResourceForm.openForm($event)"
            :IdClasificacion="IdClasificacion"
            :IdAtencion="IdAtencion"
            :readMode="readMode"
        />
    </div>
</template>

<script>

import ResourceForm from './AtencionDiagnosticoForm.vue'
import ResourceList from './AtencionDiagnosticoList.vue'

export default {
    props: {
        IdClasificacion: { type: Number },
        IdAtencion: { type: Number },
        readMode: { type: Boolean },
    },

    components: {
        ResourceForm,
        ResourceList,
    },

    data() {
        return {

        }
    },
}
</script>
