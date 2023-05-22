<template>
    <v-row>
        <v-col cols="12" class="mt-3 pb-1">
            <v-btn @click="$router.push({ name: 'emer.atenciones' })">
                <v-icon left>mdi-keyboard-backspace</v-icon>
                Volver
            </v-btn>
        </v-col>
        <v-col cols="12">
            <ResourceList ref="resourceList" @click:crud="$refs.resourceForm.openForm($event)" />
            <ResourceForm ref="resourceForm" @submited="$refs.resourceList.updateItem($event)" />
        </v-col>
    </v-row>
</template>

<script>
import ResourceForm from './../components/Estancia/EstanciaForm.vue'
import ResourceList from './../components/Estancia/EstanciaList.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
    },

    mounted(){
        const IdAtencion = this.$route.params.id || null
        this.getData(IdAtencion)
    },

    methods: {
        getData(IdAtencion) {
            this.$refs.resourceList.getData(IdAtencion)
        }
    }
}
</script>