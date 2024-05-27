<template>
    <v-data-table :headers="_headers" :items="records">

    </v-data-table>
</template>

<script>
export default {
    props: {
        action: { type: String, default: 'create' },
        disableAdd: { type: Boolean, default: false },
    },
    data: () => ({
        records: [],
        footerProps: {
            "disable-items-per-page": true,
        },
    }),
    computed: {
        _headers() {
            let headers = [
                { text: "N° Doc.", value: "DocumentoNumero", sortable: false, "width": "5rem" },
                { text: "Fecha Doc.", value: "FechaDocumento", sortable: false, "width": "5rem" },
                { text: "Farmacia", value: "AlmacenOrigen", sortable: false, "width": "10rem" },
                { text: "Código", value: "Codigo", sortable: false, "width": "5rem" },
                { text: "Nombre Producto", value: "Nombre", sortable: false },
                { text: "Tipo Salida", value: "TipoSalidaBienInsumo", sortable: false, "width": "10rem" },
                { text: "Lote", value: "Lote", sortable: false, "width": "10rem" },
                { text: "Fecha Vencimiento", value: "FechaVencimiento", sortable: false, "width": "7rem" },
                { text: "Registro Sanitario", value: "RegistroSanitario", sortable: false, "width": "10rem" },
                { text: "Saldo", value: "SaldoFarm", sortable: false, "width": "5rem" },
                { text: "Cant.", value: "Cantidad", sortable: false, "width": "5rem" },
                { text: "Precio", value: "Precio", sortable: false, "width": "5rem" },
                { text: "Total", value: "Total", sortable: false, "width": "5rem" },
                { text: "", value: "actions", sortable: false, "width": "24px" }
            ];
            if (this.action !== 'create') {
                return headers.filter(x => !['FechaDocumento', 'AlmacenOrigen', 'actions'].includes(x.value));
            }
            if (this.disableAdd) {
                return headers.filter(x => !['DocumentoNumero', 'FechaDocumento', 'AlmacenOrigen'].includes(x.value));
            }
            return headers;
        },
    }
}
</script>

<style></style>
