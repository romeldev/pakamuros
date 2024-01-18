<template>
    <v-dialog
        v-model="dialog"
        scrollable width="700"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
            :IdFua="IdFua"
        />

        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.open($event)"
            :IdFua="IdFua"

            @click:close="close($event)"
        />
    </v-dialog>
</template>

<script>

import ResourceForm from './FuaObservacionForm.vue'
import ResourceList from './FuaObservacionList.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
    },

    props: {
        IdFua: { type: Number},
    },

    data() {
        return {
            dialog: false,
        }
    },

    mounted() {
        this.$nextTick(() => {
            this.open()
        })
    },

    methods: {
        open() {
            this.dialog = true
        },

        close(items = []) {

            console.log('close index', items)
            this.dialog = false

            this.$emit('close', items)
        },
    }
}
</script>
