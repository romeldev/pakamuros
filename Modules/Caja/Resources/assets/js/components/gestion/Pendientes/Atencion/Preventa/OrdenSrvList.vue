<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon size="20" left>{{ icon }}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
        </v-card-subtitle>

        <v-card-text class="px-0 py-0" v-if="items.length > 0">
            <v-data-table dense :headers="headers" :items="items" disable-sort disable-filtering disable-pagination
                show-expand single-expand hide-default-footer :loading="loading" @dblclick:row="dblclick"
                item-key="IdOrdenPago">
                <template v-slot:expanded-item="{ headers, item }">
                    <td :colspan="headers.length" class="px-0">
                        <table width="100%">
                            <tbody>
                                <tr v-for="(detalle, idx) in item.Detalles" :key="idx">
                                    <td>{{ detalle.Nombre }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </template>

                <template v-slot:[`item.IdPreventa`]="{ item }">
                    {{ item.IdOrdenPago }}
                </template>
                <template v-slot:[`item.FechaCreacion`]="{ item }">
                    {{ item.FechaCreacion | moment('DD/MM/YYYY HH:mm') }}
                </template>

                <template v-slot:[`item.Estado`]="{ item }">
                    <v-chip x-small outlined :color="item.EstadoColor">{{ item.Estado }}</v-chip>
                </template>
                <template v-slot:[`item.Comprobante`]="{ item }">
                    <v-chip x-small outlined :title="item.ComprobanteEstado" :color="item.EstadoColor">{{ item.Comprobante }}</v-chip>
                </template>

                <template v-slot:[`item.actions`]="{ item }">
                    <v-btn @click="$emit('handleItem', item)" dark fab style="width: 24px; height: 24px;" color="primary"
                        :disabled="!item.Enabled">
                        <v-icon small>mdi-plus</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        atencion: { type: Object, default: () => { } },
        IdMedico: { type: Number },
        IdServicio: { type: Number },

        SecuenciaEstancia: { type: Number },
        IdEvolucion: { type: Number },

        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },
    },

    data() {
        return {
            icon: 'mdi-folder-open-outline',
            title: 'ORDEN - SERVICIO PAGO',

            headers: [
                { text: 'Orden Pago', value: 'IdOrdenPago', align: 'center' },
                { text: 'Fecha', value: 'FechaCreacion', align: 'center' },
                { text: 'Comprobante', value: 'Comprobante', align: 'center' },
                { text: 'Estado', value: 'Estado', align: 'center' },
                { text: 'Acciones', value: 'actions', width: 100, align: 'center' },
            ],
        }
    },

    mounted() {
        // this.getData()
    },

    methods: {
        dblclick(target, { item }) {
            if (!item.Enabled) return;
            this.$emit('handleItem', item);
        },
    }
}
</script>
<style scoped>
th {
    background-color: #f2f2f2;
    position: sticky;
    top: 0;
    padding-right: 2px;
}

td {
    border-top: thin solid #CECECE;
    border-bottom: thin solid #CECECE;
    padding-right: 2px;
}

tr:nth-child(even) {
    background-color: #f2f2f2;
}
</style>
