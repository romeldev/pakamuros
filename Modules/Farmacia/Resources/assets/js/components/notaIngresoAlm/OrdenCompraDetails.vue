<template>
    <v-dialog v-model="dialog" max-width="100rem" persistent>
        <v-card>
            <v-card-title class="justify-center warning-text">DETALLES DE ORDEN DE COMPRA</v-card-title>
            <v-card-title class="justify-center warning-text">
                <v-alert type="warning" outlined>
                    Los insumos que no tengan codigo no se cargaran en el detalle hasta que se regularizen
                </v-alert>
            </v-card-title>
            <v-card-text class="align-center justify-center scroll">
                <table width="100%">
                    <thead>
                        <tr>
                            <th></th>
                            <th>Insumo</th>
                            <th>Codigo</th>
                            <th>Solicitado</th>
                            <th>Recibido</th>
                            <th>PrecioUnit</th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(row, idx) in items" :key="idx" :set="color = getClass(row)">
                            <td :class="color">
                                <v-icon :color="isNull(row.Bien?.InsumoFarm) ? 'error' : 'success'">
                                    {{ isNull(row.Bien?.InsumoFarm) ? 'mdi-minus-box-outline' : 'mdi-checkbox-outline'
                                    }}
                                </v-icon>
                            </td>
                            <td :class="color">{{ row.Bien.Nombre }}</td>
                            <td :class="color">{{ row.Bien.InsumoFarm?.Codigo }}</td>
                            <td :class="color">
                                {{ row.CantItem }}
                            </td>
                            <td :class="color">
                                {{ row.CantRecibida }}
                            </td>
                            <td :class="color">
                                {{ row.PrecUnitMoneda }}
                            </td>
                            <td>
                                <v-btn icon @click="$refs.json.open(row.MovAlmacenDetalle.Especificaciones)" color="primary">
                                    <v-icon color="primary">mdi-information-variant-circle-outline</v-icon>
                                </v-btn>
                            </td>
                            <td :class="color">
                                <ul>
                                    <li v-for="(part, idz) in row.MovAlmacenDetalle.Parts" :key="idz">
                                        {{ part }}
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
                <v-btn elevation="0" label small color="primary" @click="close(true)">CARGAR</v-btn>
            </v-card-actions>
            <JsonMsgDialog ref="json" title="DETALLE DE REGISTRO SANITARIO" />
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data: () => ({
        dialog: false,
        resolve: null,
        items: [],
    }),
    methods: {
        async open(items) {
            this.dialog = true;
            this.items = items;
            return new Promise((resolve) => {
                this.resolve = resolve;
            });
        },
        close(value) {
            let temp = null;
            if (value) {
                temp = this.items.filter(value => !this.isNull(value.Bien?.InsumoFarm));
            }
            this.items = [];
            this.dialog = false;
            this.resolve(temp);
        },
        getClass(row) {
            return this.isNull(row.Bien?.InsumoFarm) ? 'text-error' : 'text-primary'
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

.scroll {
    height: calc(80vh - 64px - 96px - 32px);
    overflow-y: auto;
}
</style>
