<template>
    <div>
        <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)"/>

        <ResourceList ref="ResourceList" @click:crud="$refs.ResourceForm.open($event)"
            :IdAtencion="IdAtencion"
            :Atencion="Atencion"
            :readMode="readMode"
        />
    </div>
</template>

<script>

 import ResourceForm from './NotaEnfermeriaForm.vue'
import ResourceList from './NotaEnfermeriaList.vue'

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
<!-- <template>
    <div>
        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
        />

        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.open($event)"
        />
    </div>
</template>

<script>

import ResourceForm from './NotaEnfermeriaForm.vue'
import ResourceList from './NotaEnfermeriaList.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
    },
} -->
</script>
