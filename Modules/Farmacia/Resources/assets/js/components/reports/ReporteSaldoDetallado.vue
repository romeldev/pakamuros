<template>
    <v-card elevation="0" class="m-2">
      <v-card-title class="pb-1">
        <v-row>
            <v-col cols="12" class="d-flex">
                
                <v-icon left>{{ icon }}</v-icon>{{ title }}
                <v-spacer></v-spacer>
                <v-btn color="success" class="mr-2" small rounded @click="exportExcel()">
                    <!--v-icon left>󰈥</v-icon-->
                    Exportar a Excel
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
            <v-col class="col-md-5 col-lg-4">
                <v-autocomplete dense outlined
                            type="search"
                            label="Producto"
                            placeholder="Producto"
                            v-model="form.IdProducto"
                            hide-details="auto"
                            :error="form.errors.has('IdProducto')"
                            :error-messages="form.errors.get('IdProducto')"
                            @search="getData()"
                            class="input-prepend"
                        >
                </v-autocomplete>
            </v-col>
            <v-col class="col-md-5 col-lg-4">
                <v-autocomplete dense clearable outlined type="search"
                        placeholder="Almacen"
                        v-model="form.apellidos"
                        label="Almacen"
                        :items="meta.almacenOptions"
                        @search="getData()"
                ></v-autocomplete>
            </v-col>
            <!--div class="col-md-3 col-lg-3">
                <v-text-field dense outlined
                            type="search"
                            label="Nombres"
                            placeholder="Nombres"
                            v-model="form.nombres"
                            hide-details="auto"
                            :error="form.errors.has('nombres')"
                            :error-messages="form.errors.get('nombres')"
                            @search="getData()"
                            class="input-prepend"
                        >
                </v-text-field>
            </div-->
            <!--v-col class="col-md-4 col-lg-2">
                <v-text-field v-model="form.fecha_desde" type="date" clearable
                    value-format="yyyy-MM-dd" format="dd/MM/yyyy" label="Fecha Inicio" hide-details dense
                    outlined></v-text-field>
            </v-col>
            <v-col class="col-md-4 col-lg-2">
                <v-text-field v-model="form.fecha_hasta" type="date" clearable
                    value-format="yyyy-MM-dd" format="dd/MM/yyyy" label="Fecha Fin" hide-details dense
                    outlined></v-text-field>
            </v-col-->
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
        pacientes: [],
        form : new Form({
            tipoServicio: 'E',
            hc: null,
            fecha_desde : Moment().format("YYYY-MM-DD"),
            fecha_hasta: Moment().format("YYYY-MM-DD"),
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
            
            { text: "Codigo", value: "Codigo" },
            { text: "Producto", value: "Nombre" },
            { text: "Farmacia", value: "descripcion" },
            { text: "Lote", value: "Lote" },
            { text: "Stock", value: "Cantidad" },
            { text: "Precio", value: "Precio" },
            { text: "Fecha Vencimiento", value: "FechaVencimiento" },
            //{ text: " ", value: "actions", width: 100, align: "center" },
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
                console.log(JSON.stringify(this.meta.almacenOptions));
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
  