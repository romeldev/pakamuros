<template>
    <div>
        <ResourceList ref="resourceList"
            @click:crud="$refs.resourceForm.open($event)"
            :IdClasificacionDx="IdClasificacionDx"
            :SubClasificacionesDx="SubClasificacionesDx"
            :IdAtencion="IdAtencion"
            :items="items"
        />
        <ResourceForm ref="resourceForm"
            @click:item="$refs.resourceList.updateItem({item: $event})"
            :IdAtencion="IdAtencion"
            :Secuencia="Secuencia"
        />
    </div>
</template>

<script>
import { mapState } from 'vuex'
import ResourceList from './DiagnosticoList.vue'
import ResourceForm from './DiagnosticoForm.vue'
export default {
    props: {
        readonly: { type: Boolean },
        IdAtencion: { type: Number },
        IdClasificacionDx: { type: Number },
        IdFuenteFinanciamiento: { type: Number },
        items: { type: Array, default: () => [] },
        OtrasActividades: { type: Array, default: () => [] },
    },

    components: {
        ResourceList,
        ResourceForm
    },

    computed: {
        ...mapState({
            SubClasificacionesDx: state => state.repo.maestras.subclasificacionesDx,
            Secuencia: state => state.enfermeria.kardex.form.Secuencia,
        }),
    },
}
</script>
