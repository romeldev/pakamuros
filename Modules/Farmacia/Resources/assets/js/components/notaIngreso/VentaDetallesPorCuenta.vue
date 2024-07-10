<template>
    <v-dialog v-model="dialog" persistent>
        <v-card elevation="0" outlined>
            <v-card-title>
                <v-btn elevation="0" small @click="close()" color="error" title="Cerrar" fab right top absolute
                    class="btn-close">
                    <v-icon color="white">mdi-close</v-icon>
                </v-btn>
                <h6>DETALLES DE VENTA POR CUENTA</h6>
            </v-card-title>
            <v-card-text>
                <v-data-table :headers="_headers" :items="records" :loading="busy" :footer-props="footerProps"
                    :items-per-page="-1" show-expand single-expand item-key="DocumentoNumero">
                    <template v-slot:expanded-item="{ headers, item }">
                        <td :colspan="headers.length" class="px-0" :set="groupKey = getIndex(item)">
                            <v-card color="blue lighten-5">
                                <v-card-text>
                                    <v-data-table :headers="headersDet" :items="item.Detalles" :search="search">
                                        <template v-slot:top>
                                            <v-text-field v-model="search" label="NOMBRE DEL MEDICAMENTO" outlined dense
                                                hide-details></v-text-field>
                                        </template>
                                        <template v-slot:item.Nombre="{ item, index }">
                                            <span>
                                                <strong class="primary--text">({{ item.Item ?? index + 1 }})
                                                </strong> {{ item.Nombre }}
                                            </span>
                                        </template>
                                        <template v-slot:item.actions="{ item, index }">
                                            <v-btn color="primary" fab x-small dark @click="add(item, groupKey, index)">
                                                <v-icon>mdi-plus</v-icon>
                                            </v-btn>
                                        </template>
                                    </v-data-table>
                                </v-card-text>
                            </v-card>
                        </td>
                    </template>
                    <template v-slot:item.actions="{ item, index }">
                        <v-btn color="primary" fab x-small dark @click="add(item, index)">
                            <v-icon>mdi-plus</v-icon>
                        </v-btn>
                    </template>
                </v-data-table>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
import { mapActions } from "vuex";
export default {
    data: () => ({
        dialog: false,
        busy: false,
        search: "",
        records: [],
        footerProps: {
            "disable-items-per-page": true,
            "items-per-page-options": [-1],
        },
        headersDet: [
            { text: "Código", value: "Codigo", sortable: false, "width": "5rem" },
            { text: "Nombre Producto", value: "Nombre", sortable: false },
            { text: "Tipo Salida", value: "TipoSalidaBienInsumo", sortable: false, "width": "5rem" },
            { text: "Lote", value: "Lote", sortable: false, "width": "5rem" },
            { text: "Fecha Vencimiento", value: "FechaVencimiento", sortable: false, "width": "7rem" },
            { text: "Registro Sanitario", value: "RegistroSanitario", sortable: false, "width": "5rem" },
            { text: "Saldo", value: "SaldoFarm", sortable: false, "width": "5rem" },
            { text: "Cant.", value: "Cantidad", sortable: false, "width": "5rem" },
            { text: "Precio", value: "Precio", sortable: false, "width": "5rem" },
            { text: "Total", value: "Total", sortable: false, "width": "5rem" },
            { text: "", value: "actions", sortable: false, "width": "2rem" }
        ]
    }),
    computed: {
        _headers() {
            let headers = [
                { text: "N° Doc.", value: "DocumentoNumero", sortable: true },
                { text: "Fecha Doc.", value: "FechaDocumento", sortable: true },
                { text: "Farmacia", value: "AlmacenOrigen", sortable: true },
                // { text: "Código", value: "Codigo", sortable: false, "width": "5rem" },
                // { text: "Nombre Producto", value: "Nombre", sortable: false },
                // { text: "Tipo Salida", value: "TipoSalidaBienInsumo", sortable: false, "width": "5rem" },
                // { text: "Lote", value: "Lote", sortable: false, "width": "5rem" },
                // { text: "Fecha Vencimiento", value: "FechaVencimiento", sortable: false, "width": "7rem" },
                // { text: "Registro Sanitario", value: "RegistroSanitario", sortable: false, "width": "5rem" },
                // { text: "Saldo", value: "SaldoFarm", sortable: false, "width": "5rem" },
                // { text: "Cant.", value: "Cantidad", sortable: false, "width": "5rem" },
                // { text: "Precio", value: "Precio", sortable: false, "width": "5rem" },
                { text: "Total", value: "Total", sortable: false, "width": "5rem" },
                { text: "", value: "actions", sortable: false, "width": "2rem" }
            ];
            // if (this.disableAdd) {
            //     return headers.filter(x => !['DocumentoNumero', 'FechaDocumento', 'AlmacenOrigen'].includes(x.value));
            // }
            return headers;
        },
    },
    methods: {
        ...mapActions({
            fetchCommon: "farmacia/maestras/FETCH_TO_COMMON",
        }),
        open(cuenta) {
            this.dialog = true;
            this.findMovVentaDetallesPorCuenta(cuenta);
        },
        close() {
            this.search = "";
            this.records = [];
            this.dialog = false;
        },
        async findMovVentaDetallesPorCuenta(cuenta) {
            try {
                this.busy = true;
                let params = { service: 'findMovVentaDetallesPorCuenta' }
                params.params = { IdCuenta: cuenta };
                let { data } = await this.fetchCommon(params);
                this.handleVentasWithDetails(data);
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.busy = false;
            }
        },
        handleVentasWithDetails(details) {
            let groups = details.groupBy('DocumentoNumero');
            let groupKeys = Object.keys(groups);
            this.records = [];
            for (let key of groupKeys) {
                let head = {
                    DocumentoNumero: key,
                    FechaDocumento: groups[key][0].FechaDocumento,
                    AlmacenOrigen: groups[key][0].AlmacenOrigen,
                    Detalles: [],
                    Total: 0
                }
                for (let item of groups[key]) {
                    let Cantidad = item.Cantidad - item.CantidadDevuelta;
                    if (Cantidad <= 0) continue;
                    let Total = Cantidad * item.Precio;
                    head.Total += Total;
                    Total = parseFloat(Total).toFixed(2);
                    let CantidadMax = Cantidad;
                    let DocumentoNumero = item.DocumentoNumero;
                    let FechaDocumento = item.FechaDocumento;
                    let AlmacenOrigen = item.AlmacenOrigen;
                    let IdAlmacenOrigen = item.IdAlmacenOrigen;
                    head.Detalles.push({
                        ...item,
                        Cantidad,
                        Total,
                        CantidadMax,
                        DocumentoNumero,
                        FechaDocumento,
                        AlmacenOrigen,
                        IdAlmacenOrigen,
                    });
                }
                head.Total = parseFloat(head.Total).toFixed(2);
                this.records.push(head);
            }
        },
        add(item, groupKey, detKey) {
            // console.log(item, groupKey, detKey)
            //rm from records
            if (this.isNull(detKey)) {
                item.Detalles.forEach((row, idx) => {
                    this.$emit("click:select", row);
                    this.$toast2("success", `Producto ${row.Nombre} agregado`);
                });
                item.Detalles = [];
            } else {
                this.records[groupKey].Detalles.splice(detKey, 1);
                this.$emit("click:select", item);
                this.$toast2("success", `Producto ${item.Nombre} agregado`);
            }
            if (this.records[groupKey].Detalles.length == 0) {
                this.records.splice(groupKey, 1);
            }
        },
        getIndex(item) {
            let index = this.records.findIndex(x => x === item);
            return index;
        }
    }
}
</script>
<style scoped>
.btn-close {
    /* position: fixed; */
    z-index: 10000;
    top: 0px !important;
    right: 0px !important;
}
</style>
