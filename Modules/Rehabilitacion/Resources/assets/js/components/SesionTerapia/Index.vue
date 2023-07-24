<template>
    <div>
        <ResourceList ref="ResourceList"
            @click:crud="$refs.SesionEjecutar.open($event)"
            @click:triaje-crud="$refs.SesionTriaje.open($event)"
            :IdOrdenTerapia="IdOrdenTerapia"
            :items="items"
            :loading="loading"
            @update:items="$emit('update:items', $event)"
            :loadedOrder="loadedOrder"
        />

        <SesionEjecutar ref="SesionEjecutar"
            @submited="$refs.ResourceList.updateItem($event)"
            :estados="estados"
        />

        <SesionTriaje ref="SesionTriaje"
            @submited="$refs.ResourceList.updateItem($event)"
            :Paciente="Paciente"
        />
    </div>
</template>

<script>

import SesionEjecutar from './SesionEjecutar.vue'
import ResourceList from './SesionList.vue'
import SesionTriaje from './SesionTriaje.vue'

export default {
    components: {
        SesionEjecutar,
        ResourceList,
        SesionTriaje,
    },

    props: {
        IdOrdenTerapia: { type: Number },
        Paciente: { type: Object, default: {} },
        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },
        loadedOrder: { type: Boolean, default: false },
        estados: { type: Array, default: () => [] },
    }
}
</script>
