<template>
    <div>
        <p> Upload2
            {{ items}}
        </p>
        <ResourceList ref="resourceList" @click:crud="$refs.resourceForm.openForm($event)"
            :diagnosticos.sync="items"
        />
        <ResourceForm ref="resourceForm" @submited="$refs.resourceList.updateItem($event)" />
    </div>
</template>

<script>
import ResourceForm from './DiagnosticoForm.vue'
import ResourceList from './DiagnosticoList.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
    },

    // props: {
    //     diagnosticos: { type: Array, default: () => [] },
    // },

    data() {
        return {
            items: [],
        }
    },

    methods: {
        getData(IdAtencion) {
            this.$refs.resourceList.getData(IdAtencion)
        }
    }
}
</script>
