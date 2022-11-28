<template>
    <v-dialog v-model="dialog"
        scrollable persistent
        width="600"
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.openForm($event)"
            @click:close="dialog=false"
            :IdAtencion="IdAtencion"
            :IdCuenta="IdCuenta"
        />
        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
        />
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
            IdCuenta: null,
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

        openForm(IdAtencion, IdCuenta) {
            this.dialog = true
            this.IdAtencion = IdAtencion
            this.IdCuenta = IdCuenta
            this.$nextTick( () => {
                this.$refs.ResourceList.getData()
            })
        }
    }
}
</script>
