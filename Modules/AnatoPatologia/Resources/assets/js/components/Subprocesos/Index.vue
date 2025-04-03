<template>
    <div>
        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
            :IdAtencion="IdAtencion"
            :Atencion="Atencion"
        />

        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.open($event)"
            :IdAtencion="IdAtencion"
            :Atencion="Atencion"
        />
    </div>
</template>

<script>

import ResourceForm from './SubprocesosForm.vue'
import ResourceList from './SubprocesosList.vue'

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
}
</script>
