<template>
    <div>
        <v-menu offset-y top>
            <template v-slot:activator="{ on, attrs }">
                <v-btn
                    dark
                    v-bind="attrs"
                    v-on="on"
                    outlined
                    color="info"
                >
                    <v-icon left>mdi-file-document-outline</v-icon>
                    <span>Informe</span>
                </v-btn>
            </template>
            <v-list>
                <v-list-item @click="openInformAltaForm('delete')">
                    <v-list-item-title>Eliminar</v-list-item-title>
                </v-list-item>
                <v-list-item @click="openInformAltaForm('edit')">
                    <v-list-item-title>Actualizar</v-list-item-title>
                </v-list-item>
                <v-list-item @click="openInformAltaForm('create')">
                    <v-list-item-title>Generar</v-list-item-title>
                </v-list-item>
                <v-list-item @click="openInformAltaForm('reporte')">
                    <v-list-item-title>Reporte</v-list-item-title>
                </v-list-item>
            </v-list>
        </v-menu>

        <InformeAltaForm ref="InformeAltaForm" />
    </div>
</template>

<script>
import InformeAltaForm from './InformeAltaForm.vue'

export default {
    components: {
        InformeAltaForm,
    },
    props: {
        IdAtencion: { type: Number }
    },
    methods: {
        openInformAltaForm(action) {

            let item = null

            this.$refs.InformeAltaForm.open({ action, item })
        }
    }
}
</script>

<style>

</style>
