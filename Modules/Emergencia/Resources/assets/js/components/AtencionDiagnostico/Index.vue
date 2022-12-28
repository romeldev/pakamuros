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
        />
    </div>
</template>

<script>

import ResourceForm from './AtencionDiagnosticoForm.vue'
import ResourceList from './AtencionDiagnosticoList.vue'
import {mapState} from 'vuex'


export default {
    props: {
        IdClasificacion: { type: Number },
    },

    components: {
        ResourceForm,
        ResourceList,
    },

    data() {
        return {
            IdVisitaMedica: null,
        }
    },

    computed: {
         ...mapState({
            IdAtencion: (state) => state.emergencia.atencion.IdAtencion,
        }),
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
