<template>
    <div>
        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.open($event)"
            @click:triaje-crud="$refs.TriajeForm.open($event)"
            :IdOrdenTerapia="IdOrdenTerapia"
            :items="items"
            :loading="loading"
            @update:items="$emit('update:items', $event)"
            :loadedOrder="loadedOrder"
        />

        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
        />

        <TriajeForm ref="TriajeForm"
            @submited="$refs.ResourceList.updateItem($event)"
            :Paciente="Paciente"
        />
    </div>
</template>

<script>

import ResourceForm from './SesionForm.vue'
import ResourceList from './SesionList.vue'
import TriajeForm from './TriajeForm.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
        TriajeForm,
    },

    props: {
        IdOrdenTerapia: { type: Number },
        Paciente: { type: Object, default: {} },
        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },
        loadedOrder: { type: Boolean, default: false },
    }
}
</script>
