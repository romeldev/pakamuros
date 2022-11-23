<template>
    <div>
        <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)"
            :IdAtencion="IdAtencion"
            :IdClasificacion="IdClasificacion"
            :IdVisitaMedica="IdVisitaMedica"
        />

        <ResourceList ref="ResourceList" @click:crud="$refs.ResourceForm.openForm($event)"
            :IdAtencion="IdAtencion"
            :IdClasificacion="IdClasificacion"
            :IdVisitaMedica="IdVisitaMedica"
            @update:diagnosticos="$emit('update:diagnosticos', $event)"
        />
    </div>
</template>

<script>

import ResourceForm from './AtencionDiagnosticoForm.vue'
import ResourceList from './AtencionDiagnosticoList.vue'

export default {
    props: {
        IdAtencion: { type: Number },
        IdClasificacion: { type: Number },
        diagnosticos: { type: Array, default: () => [] },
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
            // this.$refs.ResourceList.getData(IdVisitaMedica)
            this.$nextTick(() => {
                this.$refs.ResourceList.getData()
            })
        }
    }
}
</script>
