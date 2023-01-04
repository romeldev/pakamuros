<template>
    <div>
        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
        />

        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.openForm($event)"
            :IdAtencion="IdAtencion"
        />
    </div>
</template>

<script>

import ResourceForm from './InterconsultaForm.vue'
import ResourceList from './InterconsultaList.vue'

export default {
    props: {
        IdAtencion: { type: Number },
    },

    components: {
        ResourceForm,
        ResourceList,
    },

    methods: {
        getData() {
            this.$nextTick(() => {
                this.$refs.ResourceList.getData()
            })
        }
    }
}
</script>
