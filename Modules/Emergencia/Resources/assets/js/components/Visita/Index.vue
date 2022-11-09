<template>
    <v-dialog v-model="dialog"
        scrollable persistent
        width="600"
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <ResourceList :IdAtencion="IdAtencion" ref="ResourceList" @click:crud="$refs.ResourceForm.openForm($event)"  @click:close="dialog=false"/>
        <ResourceForm :IdAtencion="IdAtencion" ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)" />
    </v-dialog>
</template>

<script>
import ResourceForm from './VisitaForm.vue'
import ResourceList from './VisitaList.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
    },

    data() {
        return {
            dialog: false,
            IdAtencion: null,
        }
    },

    mounted() {
        // this.openForm(362248)
    },

    methods: {
        handleClickCrud(e) {
            console.log('this.handleClickCrud', e)
            // $refs.resourceForm.openForm(e)
        },

        openForm(IdAtencion) {
            this.dialog = true
            this.IdAtencion = IdAtencion
            this.$nextTick( () => {
                this.$refs.ResourceList.getData()
            })
        }
    }
}
</script>
