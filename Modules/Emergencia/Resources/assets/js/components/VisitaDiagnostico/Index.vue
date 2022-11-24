<template>
    <div>
        <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)"
            :IdClasificacion="IdClasificacion"
            :readMode="readMode"
        />

        <ResourceList ref="ResourceList" @click:crud="$refs.ResourceForm.openForm($event)"
            :IdClasificacion="IdClasificacion"
            :IdVisitaMedica="IdVisitaMedica"
            @update:diagnosticos="$emit('update:diagnosticos', $event)"
            :readMode="readMode"
        />
    </div>
</template>

<script>

import ResourceForm from './VisitaDiagnosticoForm.vue'
import ResourceList from './VisitaDiagnosticoList.vue'

export default {
    props: {
        IdClasificacion: { type: Number },
        diagnosticos: { type: Array, default: () => [] },
        readMode: { type: Boolean },
    },

    components: {
        ResourceForm,
        ResourceList,
    },

    data() {
        return {
            IdVisitaMedica: null,
            // diagnosticos:  [],
        }
    },

    methods: {

        getData(IdVisitaMedica=null) {
            this.IdVisitaMedica = IdVisitaMedica
            this.$nextTick(() => {
                this.$refs.ResourceList.getData()
            })
        }
    }
}
</script>
