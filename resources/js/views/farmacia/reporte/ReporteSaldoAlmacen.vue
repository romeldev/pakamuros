<template>
    <div class="container">
        <v-row>
            <v-col cols="12" class="pb-0">
                <h4>Reporte: Saldos por almacén</h4>
                <hr class="mb-1 pb-1">

                <v-select
                    :items="combo_almacenes_filtro"
                    v-model="almacenSeleccionadoFiltro"
                    label="Seleccione el almacén"
                    item-value="idAlmacen"
                    item-text="descripcion"
                    @change="listado_almacen"
                ></v-select>

                <v-card>
                    <v-card-title>
                        <v-text-field
                            v-model="cabecera_buscar"
                            append-icon="mdi-magnify"
                            label="Buscar"
                            single-line
                            hide-details
                        ></v-text-field>
                    </v-card-title>
                    <v-data-table
                        dense
                        :headers="cabecera_padre"
                        :items="listado_padre"
                        :items-per-page="5"
                        :search="cabecera_buscar"
                        @click:row="handleClick"
                    ></v-data-table>
                </v-card>
            </v-col>
        </v-row>

        <v-row>
            <v-col md="6" cols="12" class="pb-0">
                <v-card>
                    <v-card-title>
                        <h6>Tabla de detalle de insumos/medicamentos</h6>
                    </v-card-title>

                    <v-data-table
                        dense
                        :headers="cabecera_hijo"
                        :items="listado_hijo"
                        :items-per-page="5"
                    ></v-data-table>
                </v-card>
            </v-col>

            <v-col md="6" cols="12" class="pb-0">
                <v-card>
                    <v-card-title>
                        <h6>Opciones para generación de reporte <span class="mdi mdi-file-excel-outline"></span>
                        </h6>
                    </v-card-title>
                    <v-card-text>
                        <form @submit.prevent="generarReporte">
                            <v-select
                                :items="combo_almacenes_reporte"
                                v-model="parametros.almacenSeleccionadoReporte"
                                item-value="idAlmacen"
                                item-text="descripcion"
                                label="Seleccione farmacia de análisis"
                            ></v-select>

                            <v-checkbox
                                label="Ordenar por nombre"
                                v-model="parametros.tipo_orden"
                            ></v-checkbox>
                            <v-checkbox
                                label="No mostrar Lote / Fecha de Vencimiento"
                                v-model="parametros.mostrar_detalle"
                            ></v-checkbox>
                            <v-checkbox
                                label="Consolidado"
                                v-model="parametros.consolidado"
                            ></v-checkbox>

                            <v-btn type="submit" color="primary" block>
                                Generar reporte
                            </v-btn>
                        </form>


                    </v-card-text>
                </v-card>
            </v-col>
        </v-row>
    </div>
</template>

<script>
export default {
    data: () => ({
        combo_almacenes_filtro: [],
        combo_almacenes_reporte: [],
        almacenSeleccionadoFiltro: 0,
        solicitud_padre: '',
        solicitud_hijo: '',
        listado_padre: [],
        listado_hijo: [],
        cabecera_buscar: '',
        parametros: {
            tipo_orden: false,
            mostrar_detalle: false,
            consolidado: false,
            almacenSeleccionadoReporte: -1
        }
    }),
    watch: {},
    computed:
        {
            cabecera_padre() {
                switch (this.solicitud_padre) {
                    case 'lista_total': {
                        return [
                            {
                                text: "Código",
                                align: "start",
                                sortable: true,
                                value: "Codigo",
                            },
                            {text: "Nombre", value: "Nombre"},
                            {text: "Stock", value: "SaldoTotal"},
                        ]
                    }
                        break;
                    case 'lista_almacen': {
                        return [
                            {
                                text: "Código",
                                align: "start",
                                sortable: true,
                                value: "Codigo",
                            },
                            {text: "Nombre", value: "Nombre"},
                            {text: "Stock", value: "SaldoTotal"},
                        ]
                    }
                        break;
                }
            },
            cabecera_hijo() {
                switch (this.solicitud_hijo) {
                    case 'lista_codigo': {
                        return [
                            {
                                text: "Almacén",
                                align: "start",
                                sortable: true,
                                value: "Almacen",
                            },
                            {text: "Cantidad", value: "cantidad"},
                            {text: "Prec. Ponderado", value: "PrecPond"},
                            {text: "Importe", value: "Importe"},
                            {text: "Código", value: "Codigo"},
                        ]
                    }
                        break;
                    case 'lista_codigo_almacen': {
                        return [
                            {
                                text: "Lote",
                                align: "start",
                                sortable: true,
                                value: "Lote",
                            },
                            {text: "Fecha Vencimiento", value: "FechaVencimiento"},
                            {text: "Cantidad", value: "Cantidad"},
                            {text: "Tipo", value: "tipo"},
                        ]
                    }
                        break;
                }
            },
        },
    mounted() {
        this.inicializar();
    },
    methods: {
        handleClick(item) {
            if (this.solicitud_padre === "lista_total") {
                this.listado_codigo(item.Codigo);
            } else {
                this.listado_codigo_almacen(item.idProducto);
            }
        },

        inicializar() {
            this.cargar_combo_almacenes();
            this.listado_total();
        },
        cargar_combo_almacenes() {
            axios.post("/api/farmacia/saldo_almacen/componentes", {solicitud: "combo_almacenes"}).then(({data}) => {
                this.combo_almacenes_filtro = data;
                this.combo_almacenes_reporte = data.slice();
                this.combo_almacenes_reporte.unshift({idAlmacen: -1, descripcion: "Todas las farmacias"});
            });
        },
        listado_total() {
            this.solicitud_padre = 'lista_total'
            axios.post("/api/farmacia/saldo_almacen/componentes", {solicitud: this.solicitud_padre}).then(({data}) => {
                this.listado_padre = data;
            });
        },
        listado_almacen() {
            this.solicitud_padre = 'lista_almacen'
            axios.post("/api/farmacia/saldo_almacen/componentes", {
                solicitud: this.solicitud_padre,
                almacen: this.almacenSeleccionadoFiltro
            }).then(({data}) => {
                this.listado_padre = data;
            });
        },
        listado_codigo(codigo) {
            this.solicitud_hijo = 'lista_codigo'
            axios.post("/api/farmacia/saldo_almacen/componentes", {
                solicitud: this.solicitud_hijo,
                codigo: codigo
            }).then(({data}) => {
                this.listado_hijo = data;
            });
        },
        listado_codigo_almacen(idProducto) {
            this.solicitud_hijo = 'lista_codigo_almacen'
            axios.post("/api/farmacia/saldo_almacen/componentes", {
                solicitud: this.solicitud_hijo,
                almacen: this.almacenSeleccionadoFiltro,
                id_producto: idProducto
            }).then(({data}) => {
                this.listado_hijo = data;
            });
        },

        generarReporte() {
            let p = this.parametros;
            let query = "?";

            query = query + `almacen=${p.almacenSeleccionadoReporte}` + '&';
            query = query + `orden=${p.tipo_orden ? 1 : 0}` + '&';
            query = query + `consolidado=${p.consolidado ? 1 : 0}` + '&';
            query = query + `detalle=${p.mostrar_detalle ? 1 : 0}`;
            window.open(
                `/farmacia/reporte/saldo_almacen/${query}`,
                "_blank"
            );
        },

    },
};
</script>

<style scoped>
.v-label {
    display: contents !important;
}
</style>
