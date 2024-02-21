<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
        </v-card-subtitle>

        <v-card-text class="px-0 py-0" v-if="items.length > 0">
            <v-data-table dense :headers="headers" :items="items" disable-sort disable-filtering disable-pagination
                show-expand single-expand hide-default-footer :loading="loading" @dblclick:row="dblclick" item-key="IdOrdenPago">
                <template v-slot:expanded-item="{ headers, item }">
                    <td :colspan="headers.length" class="px-0">
                        <v-list dense>

                            <template v-for="(detalle) in item.Detalles">
                                <v-list-item :key="detalle.IdProducto">

                                    <v-list-item-content>
                                        <v-list-item-title>
                                            {{ detalle.Nombre }}
                                        </v-list-item-title>
                                    </v-list-item-content>
                                    <!--
                                    <v-list-item-action>
                                        <v-chip outlined x-small> Cant: {{ detalle.Cantidad }}</v-chip>
                                    </v-list-item-action> -->
                                </v-list-item>
                            </template>
                        </v-list>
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

                <template v-slot:[`item.actions`]="{ item }">
                    <v-btn @click="$emit('handleItem', item)" x-small icon outlined color="primary"
                        :disabled="!item.Enabled">
                        <v-icon>mdi-plus-circle-outline</v-icon>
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
                { text: 'Codigo', value: 'IdOrdenPago' },
                { text: 'Fecha', value: 'FechaCreacion' },
                { text: 'Estado', value: 'Estado', align: 'center' },
                { text: '', value: 'actions', width: 100, align: 'center' },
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

<style></style>
