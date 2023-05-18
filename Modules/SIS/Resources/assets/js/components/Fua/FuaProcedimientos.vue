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
                <template v-slot:[`item.NumeroDx`]="{ item }" >
                    <select v-model="item.CodigoDx" style="width: 25px;">
                        <option v-for="(item, key) in diagnosticos"
                            :key="key"
                            :value="item.CodigoDx"
                        >
                            {{ item.NumeroDx }}
                        </option>
                    </select>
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
        diagnosticos: { type: Array, default: () => [] },
    },

    data() {
        return {
            icon: 'mdi-pill',
            title: 'PROCEDIMIENTOS',

            headers: [
                { text: 'TIPO', value: 'Tipo' },
                { text: 'CODIGO', value: 'Codigo' },
                { text: 'DESCRIPCION', value: 'Descripcion' },
                { text: 'IND', value: 'CantidadPrescrita' },
                { text: 'EJE', value: 'CantidadEjecutada' },
                { text: 'CodigoDx', value: 'CodigoDx', align: 'center' },
                { text: 'NumeroDx', value: 'NumeroDx', align: 'center' },
            ],
        }
    },
}
</script>

<style>

</style>
