<template>
    <div>
        {{  IdEstancia }}
        <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)"/>

        <ResourceList ref="ResourceList" @click:crud="$refs.ResourceForm.open($event)"
            :IdAtencion="IdAtencion"
            :IdEstancia="IdEstancia"
            :Atencion="Atencion"
            :readMode="readMode"
        />
    </div>
</template>

<script>

import ResourceForm from './Egreso24Form.vue'
import ResourceList from './Egreso24List.vue'

export default {
    props: {
        IdAtencion: { type: Number },
        IdEstancia: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
    },

    components: {
        ResourceForm,
        ResourceList,
    },
}
</script>
