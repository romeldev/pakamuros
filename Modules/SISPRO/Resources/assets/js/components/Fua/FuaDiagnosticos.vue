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

                <template v-slot:[`item.Actions`]="{ item, index }">
                    <v-btn small icon v-if="!readonly">
                        <v-icon @click="removeItem(item, index)" small>mdi-delete-outline</v-icon>
                    </v-btn>
                </template>
            </v-data-table>

            <error-message :message="form.errors.get('Diagnosticos')" class="ml-2" />
        </v-card-text>
    </v-card>
</template>

<script>
export default {

    props: {
        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },
        form: { type: Object },
        readonly: { type: Boolean },
    },

    data() {
        return {
            icon: 'mdi-pill',
            title: 'DIAGNÓSTICOS',

            headers: [
                { text: 'Numero', value: 'NumeroDx', width: 100, align: 'center' },
                { text: 'Codigo', value: 'CodigoDx', width: 100, align: 'center' },
                { text: 'Descripcion', value: 'Descripcion' },
                { text: 'Tipo', value: 'TipoDPR', width: 100, align: 'center' },
                { text: 'I/E', value: 'TipoIE', width: 100, align: 'center' },
                { text: '', value: 'Actions', width: 60, align: 'center' },
            ],
        }
    },

    methods: {
        removeItem(item, index) {
            // const index = this.items.findIndex(x => x.CodigoDx == item.CodigoDx)
            this.items.splice(index, 1)
        },
    }
}
</script>

<style>

</style>
