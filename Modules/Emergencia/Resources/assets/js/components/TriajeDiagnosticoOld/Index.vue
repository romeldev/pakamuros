<template>
    <div>
        <ResourceForm ref="ResourceForm" :parent-form="form" @submited="$refs.ResourceList.updateItem($event)"/>
        <ResourceList ref="ResourceList" :parent-form="form" @click:crud="$refs.ResourceForm.openForm($event)"/>
    </div>
</template>

<script>

import ResourceForm from './TriajeDiagnosticoForm.vue'
import ResourceList from './TriajeDiagnosticoList.vue'

export default {
    props: {
        form: { type: Object },
    },

    components: {
        ResourceForm,
        ResourceList,
    },

    data() {
        return {

        }
    },

    methods: {

    }
}
</script>
