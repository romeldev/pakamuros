<template>
    <v-card elevation="0" class="m-2">
      <v-card-title class="pb-1">
        <v-row>
            <v-col cols="12" class="d-flex">
                <v-icon left>{{ icon }}</v-icon>{{ title }}
                <v-spacer></v-spacer>
                <v-btn color="success" class="mr-2" small rounded @click="exportExcel()">
                    <v-icon left> mdi-microsoft-excel </v-icon>Exportar Excel
                </v-btn>
                <v-btn color="primary" small rounded @click="getData()">
                    <v-icon left>mdi-magnify</v-icon>
                    Buscar
                </v-btn>
            </v-col>
        </v-row>
        </v-card-title>
        <v-card-text class="py-1 px-0">
        <v-row class="mt-1">
            <v-col class="col-md-3 col-lg-3">
                <v-autocomplete dense clearable outlined type="search"
                        placeholder="Almacen"
                        v-model="form.almacenId"
                        label="Almacen"
                        :items="meta.almacenOptions"
                        @change="getData()"
                ></v-autocomplete>
            </v-col>
            <v-col class="col-md-5 col-lg-4">
                <v-autocomplete dense outlined clearable
                            type="search"
                            label="Producto"
                            placeholder="Producto"
                            v-model="form.productoId"
                            :items="productos"
                            hide-details="auto"
                            @keyup="buscarProducto($event)"
                            @change="getData()"
                            class="input-prepend"
                            prepend-inner-icon="mdi-table-search"
                        >
                </v-autocomplete>
            </v-col>
            <v-col class="col-md-2 col-lg-2">
                <v-text-field dense outlined clearable
                            label="Código Producto"
                            placeholder="Código Producto"
                            v-model="form.productoCodigo"
                            hide-details="auto"
                            @keyup.enter="getData()"
                            class="input-prepend"
                        >
                </v-text-field>
            </v-col>
            <v-col class="col-md-2 col-lg-2">
                <v-text-field dense outlined clearable
                            label="Lote"
                            placeholder="Lote"
                            v-model="form.lote"
                            hide-details="auto"
                            @keyup.enter="getData()"
                            class="input-prepend"
                        >
                </v-text-field>
            </v-col>
        </v-row>
        <v-data-table :headers="headers" :items="items" :loading="loading" disable-sort disable-filtering
            hide-default-footer :items-per-page="itemsPerPage" mobile-breakpoint="0" density="compact" class="mt-3">
        </v-data-table>
      </v-card-text>
      <v-card-actions>
            <div style="width: 180px">
                <v-select dense outlined v-model="itemsPerPage" :items="[10, 25, 50, 100]" label="Registros por pagina"
                    hide-details="auto" @change="getData()">
                </v-select>
            </div>
            <v-pagination class="mx-auto" v-model="page" :length="pageCount" total-visible="10"
                @input="getData(false)">
            </v-pagination>
        </v-card-actions>
    </v-card>
  </template>
  
  <script>
  export default {
    data: () => ({
        icon: "mdi-clipboard-account",
        title: "Farmacia Saldos",
        loading: false,
        apiReport: "/farmacia/reporte/saldo-detallado",
        headers: [],
        productos: [],
        form : new Form({
            almacenId: null,
            productoId: null,
            productoCodigo: null,
            lote: null,
        }),
        meta:{
            'almacenOptions': [],
        },

        items: [],
        page: 1,
        pageCount: 0,
        itemsPerPage: 10,
        pageOptions: [10, 25, 50, 100],

        headers: [
            //{ text: "IdProducto", value: "IdProducto" },
            { text: "Código", value: "Codigo" },
            { text: "Producto", value: "Nombre" },
            { text: "Almacén", value: "descripcion" },
            { text: "Lote", value: "Lote" },
            { text: "Fecha Vencimiento", value: "FechaVencimiento" },
            { text: "Registro Sanitario", value: "RegistroSanitario" },
            { text: "Stock", value: "Cantidad" },
            { text: "Precio", value: "Precio" },
            { text: "Precio Distribución", value: "PrecioDistribucion" }
        ],
    }),
    mounted() {
        this.getData()
        this.getMeta();
    },
    methods: {

        exportExcel(){

            let query = QueryString.stringify({
                ...this.form.data(),
            });
            window.open(`/farmacia/reporte/saldo-detallado/excel?${query}`, '_blank')
        },
        async buscarProducto(event){
            const dato = event.target.value.trim()
            if (dato.length >= 4) {
                try {
                const {data} = await axios.get(`/farmacia/reporte/buscar-producto?data=${dato}`);
                this.productos = data
            } catch (error) {
                this.$toast("error", error.message);
            }
            }
        },
        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true
                const {data} = await this.form.get(this.apiReport, {
                    params: {...this.form.data(),
                        page: this.page,
                        itemsPerPage: this.itemsPerPage,
                     }
                })
                this.items = data.data
                this.totalItems = data.total;        
                this.pageCount = data.last_page;
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },
        async getMeta() {
            try {
                this.loadingMeta = true;
                const params = {service: "metaSaldoDetallado"};
                const { data } = await this.form.get("/farmacia/common", { params });
                this.meta = data;
                this.loadedMeta = true;
            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.loadingMeta = false;
            }
        },

    },
  };
  </script>
  
  <style>
  </style>
  