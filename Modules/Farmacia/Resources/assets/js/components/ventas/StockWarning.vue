<template>
    <v-dialog v-model="dialog" max-width="50rem" persistent>
        <v-card>
            <v-card-title class="justify-center warning-text">ADVERTENCIA...!!!</v-card-title>
            <v-card-text class="align-center justify-center">
                <v-icon color="warning">
                    mdi-alert
                </v-icon>
                El producto cuenta con suficiente stock general....!!! <br>
                <v-icon color="error">
                    mdi-close-octagon-outline
                </v-icon>
                El producto no cuenta con suficiente stock general....!!! <br>
                Si confirma con el proceso se eliminaran los siguientes detalles y se continuara con la venta <br>
                <strong>¿Desea continuar con la venta?</strong>
            </v-card-text>
            <v-card-text class="align-center justify-center">
                <table width="100%">
                    <tbody>
                        <tr v-for="(row, idx) in items" :key="idx" :set="color = getClass(row)">
                            <td :class="color">
                                <v-icon :color="row.SaldoGen > row.Cantidad ? 'warning' : 'error'">
                                    {{ row.SaldoGen > row.Cantidad ? 'mdi-alert' : 'mdi-close-octagon-outline' }}
                                </v-icon>
                            </td>
                            <td :class="color">{{ row.Nombre }}</td>
                            <td :class="color">
                                <ul>
                                    <li v-for="(saldo, idx2) in row.Saldos" :key="idx2">
                                        <strong>({{ saldo.cantidad }})</strong> {{ saldo.Almacen }}
                                    </li>
                                </ul>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </v-card-text>
            <v-card-actions>
                <v-btn elevation="0" label outlined small color="error" @click="close(false)">CANCELAR</v-btn>
                <v-spacer></v-spacer>
                <v-btn elevation="0" label small color="primary" @click="close(true)">CONFIRMAR</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data: () => ({
        dialog: false,
        resolve: null,
        items: [],
        IdAlmacen: null
    }),
    methods: {
        async open(items, IdAlmacen) {
            this.dialog = true;
            this.items = items;
            this.IdAlmacen = IdAlmacen;
            return new Promise((resolve) => {
                this.resolve = resolve;
            });
        },
        close(value) {
            this.dialog = false;
            this.IdAlmacen = null;
            this.items = [];
            this.resolve(value);
        },
        getClass(row) {
            return row.SaldoGen > row.Cantidad ? 'text-warning' : 'text-error'
        }
    },
}
</script>

<style scoped>
.text-warning {
    color: #ff9800 !important;
}

.text-error {
    color: #f44336 !important;
}

th {
    background-color: #f2f2f2;
    position: sticky;
    top: 0;
}

td {
    border-top: thin solid #333;
    border-bottom: thin solid #333;
}

tr:nth-child(even) {
    background-color: #f2f2f2;
}
</style>
