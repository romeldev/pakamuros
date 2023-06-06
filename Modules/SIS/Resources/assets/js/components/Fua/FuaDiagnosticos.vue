<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
        </v-card-subtitle>

        <v-card-text class="px-0 py-0">
            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                :loading="loading"
                height="300px"
            >
                <template v-slot:[`item.Fecha`]="{ item }" >
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm') }}
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
export default {

    props: {
        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },
    },

    data() {
        return {
            icon: 'mdi-pill',
            title: 'DIAGNÓSTICOS',

            headers: [
                { text: 'Numero', value: 'NumeroDx' },
                { text: 'Descripcion', value: 'Descripcion' },
                { text: 'Tipo', value: 'TipoDPR' },
                { text: 'Codigo', value: 'CodigoDx' },
                { text: 'I/E', value: 'TipoIE' },
            ],
        }
    },
}
</script>

<style>

</style>
