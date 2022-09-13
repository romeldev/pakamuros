<template>
    <v-card outlined>
        <v-card-text>
            <v-row no-gutters>
                <!-- fuente_financiamiento -->
                <v-col cols="12">
                    <v-btn small text color="primary" @click="openBuscarDiagnostico()">
                        <v-icon left>mdi-magnify</v-icon>
                        Buscar
                    </v-btn>
                </v-col>
                <v-col cols="12">
                    <v-data-table dense
                        :headers="headers"
                        :items="form.diagnosticos"
                        search="search"
                        disable-pagination
                        disable-filtering
                        disable-sort
                        hide-default-footer
                    >
                    </v-data-table>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        form: { type: Object }
    },

    data() {
        return {
            headers: [
                { value: 'cie', text: 'CIE' },
                { value: 'descrip', text: 'DESCRIPCION' },
                { value: 'actions', text: 'ACCIONES' },
            ]
        }
    },

    methods: {
        openBuscarDiagnostico() {
            alert('open searcher')
        }
    }
}
</script>

<style>

</style>